<?php

namespace App\Models;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Api\MessageController;
use App\Http\Resources\MessageResource;
use App\Jobs\SaveMessageJob;
use App\Jobs\UpdateSellerOrdersListJob;
use App\Notifications\CustomNovaNotification;
use App\Services\MessageService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Laravel\Nova\Actions\Actionable;
use App\Http\Controllers\Api\EmailController;
use Illuminate\Support\Str;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Laravel\Nova\Notifications\NovaNotification;
use Laravel\Nova\URL;
use Illuminate\Support\Facades\Notification;
use Barryvdh\DomPDF\Facade\Pdf;

class Order extends Model
{
    use Actionable;

    protected $fillable = ['total_amount', 'ordered_at', 'customer_id', 'status_id', 'brand_id', 'referrer', 'delivery_method_id', 'payment_method_id', 'discount', 'tax', 'created_at', 'done_at'];

    protected $casts = [
        'ordered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'done_at' => 'datetime'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $order->readable_id = self::generateReadableId($order);
            $order->access_key_hash = self::generateAccessKeyHash();
        });

        static::created(function ($order) {

            $superadmins = User::role(['super-admin'])->get();
            $brandAdmin = User::role('admin')
                ->whereHas('brands', function ($query) use ($order) {
                    $query->where('id', $order->brand->id);
                })->first();

            $storeName = $order->brand->company_name;

            Notification::send($superadmins, CustomNovaNotification::make()
                ->message("New order created. Store: $storeName, ID:$order->readable_id")
                ->type('info'));

            if ($brandAdmin) {
                Notification::send($brandAdmin, CustomNovaNotification::make()
                    ->message("New order created. Store: $storeName, ID:$order->readable_id")
                    ->type('info'));
            }


            $sellers = User::role(['seller'])->get();

            Notification::send($sellers, CustomNovaNotification::make()
                ->message("New order created. Store: $storeName, ID:$order->readable_id")
                ->action('View details', "/manage-order?orderId=$order->id")
                ->type('info'));

        });


        static::updated(function ($order) {

            if ($order->wasChanged('status_id') && $order->getOriginal('status_id') !== $order->status_id) {
                $order->customer->calculateTotalSpent();
                $emailController = new EmailController();
                $messageService = new MessageService();
                $previousStatus = OrderStatus::find($order->getOriginal('status_id'));
                $currentStatus = OrderStatus::find($order->status_id);

                if ($previousStatus && $currentStatus) {
                    $messageData = [
                        'type' => 'status',
                        'order_id' => $order->id,
                        'content' => "Order Status Change: $previousStatus->display_name -> $currentStatus->display_name ",
                    ];
                    $messageService->handleOrderStatusChange($messageData);


                    if ($currentStatus->system_name === OrderStatus::CANCELED_BY_STORE) {
                        $messageService->sendCancelledOrderMessage($order);
                    }

                    if ($currentStatus->system_name === OrderStatus::NEW_STATUS) {
                        $messageService->sendOrderPlacedMessage($order);
                    }

                }

                Log::info('Order updated', [
                    'order_id' => $order->id,
                    'previous_status' => $order->getOriginal('status_id'),
                    'current_status' => $order->status_id,
                ]);


                // Check if the new status has a superstatus of 'completed'
                if ($order->status->superstatus === 'completed') {
                    // Check if an invoice already exists for this order
                    if (!Invoice::where('order_id', $order->id)->exists()) {
                        // Create a new invoice
                        Invoice::create([
                            'order_id' => $order->id,
                            'invoice_number' => self::generateInvoiceNumber(),
                            'issue_date' => now(),
                        ]);
                    }
                }

                $invoice = Invoice::with(['order.brand.city', 'order.brand.country', 'order.customer', 'order.orderItems.product'])->where('order_id', $order->id)->first();
                $emailController->handleOrderStatusChange($order, $order->status_id, $order->status->superstatus === 'completed' ? $invoice : null);

                broadcast(new OrderStatusUpdated($order, $order->status_id));
            }
        });
    }

    public static function generateReadableId($order)
    {
        $brand = $order->brand;
        $brandIdentifier = $brand->acronym; // Use acronym field
        $date = now();
        $randomString = strtoupper(Str::random(5));

        return sprintf('%s-%s-%s%s-%s', $brandIdentifier, $date->year, $date->format('m'), $date->format('d'), $randomString);
    }

    // Calculate subtotal order amount

    public static function generateAccessKeyHash()
    {
        return hash('sha256', Str::random(40));
    }

    // Calculate total order amount

    public static function generateInvoiceNumber()
    {
        return 'INV-' . strtoupper(Str::random(8));
    }

    // Calculate applied to discount price (product prices that categories matched promocode categories)

    public static function calculateAmountPercentageChange(float $currentAmount = 0.0, float $previousAmount = 0.0): float
    {
        if (!$previousAmount) {
            return $currentAmount > 0 ? 100 : 0;
        }

        return $currentAmount > 0 ? round((($currentAmount - $previousAmount) / $previousAmount) * 100, 1) : round(0, 1);
    }

    // Calculate discount amount

    public static function getOrderData($orderId = null)
    {
        $query = Order::select([
            'orders.id',
            'orders.readable_id',
            'oc.seller_commission as commission',
            'os.display_name',
            'p.id as productId',
            'p.name as productName',
            'p.stock_status',
            'p.icon as productImage',
            DB::raw('MAX(oi.product_price) as max_product_price'),
            'oi.product_price',
            'dm.time_in_minutes',
            'orders.created_at',
            DB::raw('COUNT(oi.product_id) as total_products')
        ])
            ->join('order_statuses as os', 'os.id', '=', 'orders.status_id')
            ->leftJoin('order_items as oi', 'oi.order_id', '=', 'orders.id')
            ->leftJoin('products as p', 'p.id', '=', 'oi.product_id')
            ->leftJoin('order_claims as oc', 'oc.order_id', '=', 'orders.id')
            ->leftJoin('delivery_methods as dm', 'dm.id', '=', 'orders.delivery_method_id')
            ->groupBy('orders.id')
            ->orderBy('orders.ordered_at', 'desc');

        if ($orderId) {
            $query->addSelect([
                'c.email',
                'c.id as customer_id',
                'pm.name as payment',
                'countries.name as country'
            ])
                ->join('customers as c', 'c.id', '=', 'orders.customer_id')
                ->join('countries', 'countries.code', '=', 'c.country')
                ->join('payment_methods as pm', 'pm.id', '=', 'orders.payment_method_id')
                ->where('orders.id', $orderId);
        }

        return $query->get();
    }

    // Tax country amount

    public static function calculateDueDate($delivery, $created_at)
    {
        preg_match('/(\d+)\s*(\w+)/', $delivery, $matches);
        $amount = (int)$matches[1];
        $unit = strtolower($matches[2]);

        $createdAt = Carbon::parse($created_at);

        switch ($unit) {
            case 'min':
            case 'mins':
            case 'minute':
            case 'minutes':
                $updatedAt = $createdAt->addMinutes($amount);
                break;
            case 'hour':
            case 'hours':
                $updatedAt = $createdAt->addHours($amount);
                break;
            case 'day':
            case 'days':
                $updatedAt = $createdAt->addDays($amount);
                break;
            default:
                return $createdAt;
        }

        return $updatedAt->format('M j, g:i A');
    }


    // Calculate total customization options price for all products or that products match promocode categories

    public static function getClaimStatus($id)
    {
        $statusIds = OrderStatus::whereIn('system_name', ['needs_customer_input', 'done', 'processing'])
            ->pluck('id', 'system_name');

        $baseStatus = match ($id) {
                $statusIds['needs_customer_input'] ?? null => 'Awaiting Input',
                $statusIds['done'] ?? null => 'Completed',
                $statusIds['processing'] ?? null => 'Claimed',
            default => 'Unclaimed'
        };

        return $baseStatus;
    }

    public function getSubtotalPriceAttribute()
    {
        $orderItems = $this->orderItems()->with('product')->get();
        $totalProductsPrice = $orderItems->sum(function ($orderItem) {
            return $orderItem->product_price * $orderItem->qty;
        });

        $customizationOptionsTotalPrice = $this->calculateTotalCustomizationOptionsPrice();


        return round($totalProductsPrice + $customizationOptionsTotalPrice, 2);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function calculateTotalCustomizationOptionsPrice($promocodeCategories = [])
    {
        $orderItems = $this->orderItems()->with('product.categories')->get();
        return round($orderItems->sum(function ($orderItem) use ($promocodeCategories) {
            if (count($promocodeCategories) > 0) {
                $productCategories = $orderItem->product->categories->pluck('id');
                if ($promocodeCategories->intersect($productCategories)->isEmpty()) {
                    return 0;
                }
            }
            return $orderItem->customization_options_price;
        }), 2);
    }

    public function calculateTotalAmount()
    {
        $subtotal = $this->subtotal_price;
        $discountAmount = $this->discount_amount;
        $taxAmount = $this->tax_amount;
        $shipping = $this->deliveryMethod->price;

        return round((($subtotal - $discountAmount) + $taxAmount + $shipping), 2);
    }

    public function getDiscountAmountAttribute()
    {
        $appliedToDiscountPrice = $this->calculateAppliedToDiscountPrice();

        $discountAmount = round($appliedToDiscountPrice > 0 ? ($this->discount * $appliedToDiscountPrice) / 100 : 0, 2);

        return $discountAmount;
    }

    public function calculateAppliedToDiscountPrice()
    {
        if (!$this->promocode) {
            return 0;
        }
        $promocodeCategoriesId = $this->promocode->categories->pluck('id');

        $orderItems = $this->orderItems()->with('product.categories')->get();
        $totalProductsPriceMatchCategories = round($orderItems->sum(function ($orderItem) use ($promocodeCategoriesId) {
            $productCategories = $orderItem->product->categories->pluck('id');
            if ($promocodeCategoriesId->intersect($productCategories)->isNotEmpty()) {
                return $orderItem->product_price * $orderItem->qty;
            }
            return 0;
        }), 2);

        $customizationOptionsTotalPriceMatchCategories = $this->calculateTotalCustomizationOptionsPrice($promocodeCategoriesId);

        return $totalProductsPriceMatchCategories + $customizationOptionsTotalPriceMatchCategories;
    }

    public function getTaxAmountAttribute()
    {
        return round($this->tax > 0 ? (($this->subtotal_price - $this->discount_amount) * $this->tax) / 100 : 0, 2);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function order()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function status()
    {
        return $this->belongsTo(OrderStatus::class, 'status_id', 'id');
    }

    public function orderStatus()
    {
        return $this->belongsTo(OrderStatus::class, 'status_id', 'id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function deliveryMethod()
    {
        return $this->belongsTo(DeliveryMethod::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items');
    }

    public function sellers()
    {
        return $this->belongsToMany(Seller::class, 'order_claims');
    }

    public function promocode()
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id');
    }

    public function orderClaims()
    {
        return $this->hasMany(OrderClaim::class);
    }

    public function scopeCompletedBetweenDates(Builder $query, $startDate, $endDate = null)
    {
        if ($endDate === null) {
            $endDate = now();
        }


        return $query->filterByBrand()->whereBetween('created_at', [$startDate, $endDate]);
//            ->whereRelation('status', 'superstatus', 'completed');
    }

    public function scopeCompleted(Builder $query)
    {

        return $query->filterByBrand();
        //            ->whereRelation('status', 'superstatus', 'incomplete');
    }

    public function scopeFilterByBrand(Builder $query)
    {
        if ($brandId = session('selected_brand')) {
            return $query->where('brand_id', $brandId);
        }

        return $query;
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function processStock()
    {
        if ($this->status->system_name === 'new') {
            $allStockAvailable = true;
            $orderItems = $this->orderItems()->with('product')->get();

            foreach ($orderItems as $orderItem) {
                $stockItem = Stock::where('product_id', $orderItem->product_id)
                    ->where('status', 'available')
                    ->first();

                if (!$stockItem) {
                    $allStockAvailable = false;
                    break;
                }
            }

            if ($allStockAvailable) {

                foreach ($orderItems as $orderItem) {
                    $stockItem = Stock::where('product_id', $orderItem->product_id)
                        ->where('status', 'available')
                        ->first();

                    $stockItem->update([
                        'status' => 'sold',
                        'order_id' => $this->id,
                    ]);
                }

                $this->update(['status_id' => OrderStatus::where('system_name', 'auto_processing')->first()->id]);

                $this->update(['status_id' => OrderStatus::where('system_name', 'done')->first()->id]);
            }
        }
    }

    public function unreadSellerMessages($sellerId)
    {
        return $this->messages()->whereNull('read_at')->where('seller_id', $sellerId)->whereNotNull('customer_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function lastMessage()
    {
        return $this->messages()->latest()->first();
    }

    public function getStatusDisplayNameAttribute()
    {
        return optional($this->status)->system_name;
    }
}
