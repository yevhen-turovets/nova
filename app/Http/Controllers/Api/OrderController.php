<?php

namespace App\Http\Controllers\Api;

use App\Helpers\CurrencyFormatter;
use App\Jobs\UpdateSellerOrdersListJob;
use App\Notifications\CustomNovaNotification;
use App\Services\MessageService;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderPlaceRequest;
use App\Models\Country;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Payment;
use App\Models\OrderStatus;
use App\Models\DeliveryMethod;
use App\Models\PromoCode;
use App\Models\PaymentMethod;
use App\Models\OrderClaim;
use App\Services\PaymentServiceFactory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Api\EmailController;
use App\Models\OrderIssue;
use App\Models\Seller;
use App\Models\SellerTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Laravel\Nova\URL;

class OrderController extends Controller
{
    protected $messageSerivce;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }

    public function placeOrder(OrderPlaceRequest $request)
    {

        $validated = $request->validated();
        // Start a transaction
        DB::beginTransaction();

        try {
            // Get brand_id from request attributes
            $brandId = $request->attributes->get('brand_id');

            // Check if customer exists, otherwise create a new one
            $customer = Customer::firstOrCreate(
                ['email' => $validated['customer']['email']],
                [
                    'first_name' => $validated['customer']['first_name'],
                    'last_name' => $validated['customer']['last_name'],
                    'country' => $validated['customer']['country'],
                    'province' => data_get($validated['customer'], 'province', null),
                    'city' => $validated['customer']['city'],
                    'post_code' => $validated['customer']['post_code'],
                    'billing_address_line1' => $validated['customer']['billing_address'],
                    //                    'billing_address_line1' => data_get($validated['customer'], 'billing_address_line1', null),
                    //                    'billing_address_line2' => data_get($validated['customer'], 'billing_address_line2', null),
                    'customer_type' => 'registered',
                    'brand_id' => $brandId,
                    'phone_number' => $validated['customer']['phone_number'] ?? null,
                    'country_id' => $validated['customer']['country_id']
                ]
            );

            // Set default status to 'Payment Not Initiated'
            $statusId = OrderStatus::where('system_name', 'payment_not_initiated')->first()->id;

            // Capture referrer
            $referrer = parse_url($request->headers->get('referer'), PHP_URL_SCHEME) . '://' . parse_url($request->headers->get('referer'), PHP_URL_HOST) . (parse_url($request->headers->get('referer'), PHP_URL_PORT) ? ':' . parse_url($request->headers->get('referer'), PHP_URL_PORT) : '');

            // Get delivery method
            $deliveryMethod = DeliveryMethod::findOrFail($validated['delivery_method_id']);

            // Get delivery method
            $paymentMethod = PaymentMethod::findOrFail($validated['payment_method_id']);

            // Calculate discount
            $discount = 0;
            $promoCode = null;

            if (!empty($validated['promo_code'])) {
                $promoCode = PromoCode::where('name', $validated['promo_code'])->where('status', 'active')->first();
                if ($promoCode) {
                    $discount = $promoCode->product_discount;
                }
            }

            // Calculate tax country
            $tax = 0;
            if (!empty($validated['tax_country'])) {
                $taxCountry = Country::where('code', $validated['tax_country'])->where('tax', '>', 0)->first();
                if ($taxCountry) {
                    $tax = $taxCountry->tax;
                }
            }

            // Create the order
            $order = Order::create([
                'customer_id' => $customer->id,
                'brand_id' => $brandId,
                'total_amount' => 0,
                'status_id' => $statusId,
                'ordered_at' => now(),
                'referrer' => $referrer,
                'delivery_method_id' => $deliveryMethod->id,
                'payment_method_id' => $paymentMethod->id,
                'discount' => $discount,
                'tax' => $tax
            ]);

            // attach promo_code_id to order
            if ($promoCode) {
                $order->promocode()->associate($promoCode);
                $order->save();
            }

            // Create order items
            foreach ($validated['products'] as $productData) {
                $product = Product::findOrFail($productData['product_id']);

                if ($productData['customization_form_content'] && !$product->customisation_form_id) {
                    throw new \Exception("Customization form content is not allowed for product with id $product->id.");
                };

                if ($product->limit_per_order && $productData['qty'] > 1) {
                    throw new \Exception("The quantity of product with id $product->id is limited: 1 item per order.");
                }

                $orderItemData = [
                    'product_id' => $product->id,
                    'qty' => $productData['qty'],
                    'product_price' => $product->price,
                    'customization_form_content' => json_decode('{}'),
                    'seller_commission' => round($product->getCommissionAmount() * $productData['qty'], 2)
                ];

                if ($productData['customization_form_content'] && count($productData['customization_form_content']) > 0) {
                    $orderItemData['customization_form_content'] = $productData['customization_form_content'];
                }

                if ($productData['login_form_content'] && count($productData['login_form_content']) > 0) {
                    $orderItemData['login_form_content'] = json_encode($productData['login_form_content']);
                }

                if ($productData['productOption'] && count($productData['productOption']) > 0) {
                    $orderItemData['product_options'] = $productData['productOption'];
                }


                $orderItem = new OrderItem($orderItemData);
                $orderItem->seller_commission += $orderItem->calculateCustomizationOptionsCommission();

                $order->orderItems()->save($orderItem);
            }

            // Get total order amount
            $totalAmount = $order->calculateTotalAmount();
            // Get subtotal order amount
            $subtotal = $order->subtotal_price;
            // Get discount order amount
            $discountAmount = $order->discount_amount;

            // Update total amount
            $order->update(['total_amount' => $totalAmount]);

            // Trigger email notification for new order
            $emailController = new EmailController();
            $emailController->handleOrderStatusChange($order, $statusId);

            UpdateSellerOrdersListJob::dispatch($order, 'push');

            // Commit the transaction
            DB::commit();

            $orderDetails = [
                'order_id' => $order->readable_id,
                'hash' => $order->access_key_hash,
                'date' => $order->ordered_at->format('F j, Y'),
                'products' => $order->orderItems->map(function ($item) {
                    return [
                        'name' => $item->product->name,
                        'quantity' => $item->qty,
                        'price' => (float)$item->product->price,
                        'customization_options_price' => $item->customization_options_price,
                        'total_price' => $item->total_price
                    ];
                }),
                'subtotal' => $subtotal,
                'discount' => $order->discount,
                'discountAmount' => $discountAmount,
                'tax' => $order->tax,
                'taxAmount' => $order->tax_amount,
                'countryTax' => $taxCountry->code ?? null,
                'shippingFee' => $deliveryMethod->price,
                'eta' => $deliveryMethod->description,
                'paymentMethod' => $paymentMethod->id,
                'total' => $order->total_amount,
            ];

            return response()->json($orderDetails, 201);
        } catch (\Exception $e) {
            // Rollback the transaction
            DB::rollBack();

            return response()->json(['error' => 'Failed to place order', 'details' => $e->getMessage()], 500);
        }
    }

    public function OrderIndex()
    {
        $seller = Seller::where('user_id', Auth::id())->first();
        $isSuperSeller = $seller->works_for_supplier_id === null;

        $claimedOrderIds = OrderClaim::pluck('order_id')->toArray();

        $orders = Order::getOrderData()->map(function ($order) use ($seller, $isSuperSeller, $claimedOrderIds) {
            $order->dueDate = Order::calculateDueDate("$order->time_in_minutes minutes", $order->created_at);

            if (!in_array($order->id, $claimedOrderIds)) {
                $order->claimStatus = 'Unclaimed';
            } else {
                $order->claimStatus = OrderClaim::checkOrderStatus($order->id, $seller->id, $isSuperSeller);
            }

            return $order;
        });

        return response()->json($orders);
    }


    public function initiatePayment(Request $request)
    {
        $data = $request->validate([
            'hash' => 'required|string|exists:orders,access_key_hash',
            'payment_method_id' => 'required|integer|exists:payment_methods,id'
        ]);

        $order = Order::with('brand.paymentProvider')->where('access_key_hash', $data['hash'])->firstOrFail();

        // Cancel previous payments that are not expired or failed
        $order->payments()->whereNotIn('status', ['expired', 'failed'])->update(['status' => 'canceled']);

        $productDescription = $order->orderItems->map(function ($item) {
            return $item->qty . 'x ' . $item->product->name;
        })->join(', ');

        $paymentMethod = PaymentMethod::where('id', $data['payment_method_id'])->where('is_enabled', 1)->first();

        if (!$paymentMethod) {
            return response()->json(['error' => 'Failed to initiate payment', 'details' => 'Payment method is not enabled'], 400);
        }

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_provider_id' => $order->brand->payment_provider_id,
            'payment_method_id' => $paymentMethod->id,
            'amount' => $order->total_amount,
            'shipping' => $order->deliveryMethod->price,
            'discount' => $order->discount_amount,
            'total' => $order->total_amount + $order->deliveryMethod->price,
            'product' => $productDescription,
            'customer_email' => $order->customer->email,
            'customer_first_name' => $order->customer->first_name,
            'customer_last_name' => $order->customer->last_name,
            'customer_phone' => $order->customer->phone_number,
            'customer_address' => json_encode([
                'line1' => $order->customer->billing_address_line1,
                'line2' => $order->customer->billing_address_line2,
                'city' => $order->customer->city,
                'zip' => $order->customer->post_code,
                'state' => $order->customer->province,
                'country' => $order->customer->country,
                'country_code' => $order->customer->country,
                'street' => $order->customer->billing_address_line1,
                'number' => '',
                'name' => [
                    'first' => $order->customer->first_name,
                    'last' => $order->customer->last_name
                ]
            ]),
            'shipping_method' => $order->deliveryMethod->title,
            'status' => 'pending',
            'initiation_date' => now(), // Set initiation date
        ]);

        // Update order status to 'Payment In Progress'
        $order->update(['status_id' => OrderStatus::where('system_name', 'payment_in_progress')->first()->id]);

        try {
            $paymentService = PaymentServiceFactory::create($order->brand->paymentProvider);
            $paymentDetails = $paymentService->processPayment($payment);

            return response()->json([
                'payment_hash' => $payment->payment_hash,
                'payment_url' => $payment->payment_url,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to initiate payment', 'details' => $e->getMessage() . $e->getTraceAsString()], 500);
        }
    }

    public function confirmOrderPayment(Request $request)
    {
        $request->validate([
            'hash' => 'required|string|exists:orders,access_key_hash',
        ]);

        $order = Order::with('brand.paymentProvider', 'stocks')->where('access_key_hash', $request->input('hash'))->firstOrFail();

        // Check if the payment provider has callbacks enabled
        if ($order->brand->paymentProvider->hooks_on) {
            return response()->json(['message' => 'Order payment status will be switched by a callback']);
        }

        // Check if the previous status was 'payment_in_progress'
        if ($order->status->system_name === 'payment_in_progress') {
            // Update order status to 'New'
            $order->update(['status_id' => OrderStatus::where('system_name', 'new')->first()->id]);

            // Update payment confirmation date
            $payments = $order->payments()->where('status', 'pending')->get();

            foreach ($payments as $payment) {
                $payment->confirmation_date = now();
                $payment->status = 'completed';
                $payment->save();
            }

            // Process stock for the order
            $order->processStock();
        }

        return response()->json(['message' => 'Order status updated to new']);
    }

    public function getOrderInfo(Request $request)
    {
        $orderId = $request->query('orderId');
        $order = Order::getOrderData($orderId);
        $orderData = Order::with(['orderItems', 'sellers', 'deliveryMethod', 'brand'])->find($orderId);
        $commission = $orderData?->orderItems->sum('seller_commission') ?? 0;
        $products = OrderItem::select(['p.name as product_name', 'product_price as price', 'p.stock_status', 'qty', 'p.icon', 'customization_form_content', 'login_form_content'])
            ->join('products as p', 'p.id', '=', 'product_id')
            ->where('order_id', $orderId)
            ->get()
            ->toArray();


        $products = array_map(function ($product) {
            $product['price'] = CurrencyFormatter::formatPrice($product['price'], config('app.instance_currency'));
            return $product;
        }, $products);


        $sellerAssigned = OrderClaim::with('seller')->where('order_id', $orderId)->latest('created_on_utc')->first();

        $seller = Seller::where('user_id', Auth::id())->first();
        $isSuperSeller = $seller && $seller->works_for_supplier_id === null;

        $customForm = [];
        $userDetails = [];

        foreach ($products as $product) {
            if (empty($product['customization_form_content'])) {
                continue;
            }

            $customForm[] = ['product_name' => true, 'value' => $product['product_name']];

            foreach ($product['customization_form_content'] as $key => $value) {
                $title = ucfirst(trim(implode(' ', preg_split('/(?=[A-Z])/', $key))));
                $price = '';

                if (is_array($value)) {
                    $selectedValues = array_keys(array_filter($value, fn($v) => $v === true));

                    foreach ($selectedValues as $item) {

                        $parts = explode('|', $item);
                        $name = $parts[0] ?? null;
                        $price = $parts[1] ?? null;

                        if (isset($name) && isset($price)) {
                            $customForm[] = [
                                'title' => $title,
                                'value' => ucfirst($name),
                                'price' => CurrencyFormatter::formatPrice((float)$price, config('app.instance_currency'))
                            ];


                        }
                    }
                } else {
                    $parts = explode('|', $value . '|');
                    $value = $parts[0] ?? null;
                    $price = $parts[1] ?? null;

                    if (isset($value) && isset($price)) {
                        $customForm[] = [
                            'title' => $title,
                            'value' => ucfirst($value),
                            'price' => CurrencyFormatter::formatPrice((float)$price, config('app.instance_currency'))
                        ];
                    }
                }
            }

            $customForm[] = ['separator' => true];

            $loginContent = json_decode($product['login_form_content'] ?? '');

            if ($loginContent && isset($loginContent->eaWebAppLogin, $loginContent->eaWebAppPassword)) {
                $userDetails[] = ['title' => 'PSN ID', 'value' => $loginContent->eaWebAppLogin];
                $userDetails[] = ['title' => 'PSN Password', 'value' => $loginContent->eaWebAppPassword];
            } else {
                $userDetails[] = ['title' => 'PSN ID', 'value' => 'N/A'];
                $userDetails[] = ['title' => 'PSN Password', 'value' => 'N/A'];
            }

            $userDetails[] = ['separator' => true];
        }

        $customForm[] = [
            'downItems' => [
                ['title' => 'Supplier Commission', 'price' => CurrencyFormatter::formatPrice($commission, config('app.instance_currency'))]
            ]
        ];

        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }
        $orderInfo = new \stdClass();
        foreach ($order as $item) {
            $orderInfo->statuses = $this->getStatuses();
            $orderInfo->orderId = $item['readable_id'];
            $orderInfo->display_name = $item['display_name'];
            $orderInfo->status = OrderClaim::checkOrderStatus($orderId, $sellerAssigned->seller_id ?? null, $isSuperSeller);
            $orderInfo->accountDetails[] = ['upperItems'];
            $orderInfo->accountDetails[] = ['downItems'];
            $orderInfo->commission = CurrencyFormatter::formatPrice($commission, config('app.instance_currency'));

            $orderInfo->customer_id = $item['customer_id'];

            $orderInfo->accountDetails = array_merge(
                [['upperItems' => $products]],
                $userDetails,
                [['title' => 'Backup', 'value' => $item['backup'] ?? 'Not yet submitted by customer']]
            );

            $orderInfo->general = [
                ['title' => 'Payment', 'value' => $item['payment']],
                ['title' => 'Date', 'value' => Carbon::parse($item['created_at'])->format('M j, Y')],
                ['title' => 'Billing Country', 'value' => $item['country']]
            ];

            if (auth()->user()->isAdmin() && $orderData) {
                $taxPercentage = $orderData->tax ?? 0;
                $orderInfo->orderInformation = [
                    ['title' => 'Subtotal', 'value' => CurrencyFormatter::formatPrice($orderData->subtotal_price, config('app.instance_currency'))],
                    ['title' => "Tax ($taxPercentage%)", 'value' => CurrencyFormatter::formatPrice($orderData->tax_amount, config('app.instance_currency'))],
                    ['title' => 'Shipping Fee', 'value' => CurrencyFormatter::formatPrice($orderData->deliveryMethod->price, config('app.instance_currency'))],
                    ['title' => 'Discount', 'value' => CurrencyFormatter::formatPrice($orderData->discount_amount, config('app.instance_currency'))],
                    ['title' => 'Total amount', 'value' => CurrencyFormatter::formatPrice($orderData->total_amount, config('app.instance_currency'))]
                ];
            }

            $orderInfo->customization = $customForm;
            $orderInfo->sellerAssigned = $sellerAssigned?->seller
                ? "{$sellerAssigned->seller->first_name} {$sellerAssigned->seller->last_name}"
                : '';

            $orderInfo->sellerAssignedId = $sellerAssigned?->seller ? $sellerAssigned->seller_id : '';

            $orderInfo->current_user_can_chat = auth()->user() && ((auth()->user()->isSeller() && $sellerAssigned?->seller?->id === auth()->user()?->seller?->id) || (auth()->user()->isSuperAdmin() || $orderData?->brand->admin_id === auth()->user()->id));
        }

        return response()->json($orderInfo);
    }

    public function getStatuses()
    {
        $statuses = OrderStatus::all(['id', 'system_name', 'display_name']);

        return $statuses->map(function ($status) {
            return [
                'id' => $status->id,
                'value' => $status->system_name,
                'label' => $status->display_name,
            ];
        });
    }

    public function claimOrder(Request $request)
    {
        $sellerId = $request->query('sellerId');
        $orderId = $request->query('orderId');
        $isAdmin = filter_var($request->query('is_admin', false), FILTER_VALIDATE_BOOLEAN);

        if (!$orderId || !$sellerId) {
            return response()->json(['message' => 'Missing orderId or sellerId'], 400);
        }

        $claimedOrder = OrderClaim::where('order_id', $orderId)
            ->where('seller_id', $sellerId)
            ->first();

        if ($claimedOrder) {
            $order = Order::find($orderId);
            $order->update([
                'status_id' => OrderStatus::where('system_name', 'processing')->first()->id
            ]);
            UpdateSellerOrdersListJob::dispatch($order, 'update');
            return response()->json(['message' => 'Order status updated to Claimed']);
        }

        $order = Order::with('orderItems', 'orderClaims')->find($orderId);
        if ($order && $order->orderClaims->count() > 0) {
            $previousSellerId = $order->orderClaims->last()->seller_id;
            $this->messageService->sendSellerChangedMessage($order, $previousSellerId, $sellerId);
            $order->orderClaims()->delete();
        } elseif ($order && $order->orderClaims->count() === 0) {
            $this->messageService->sendSellerStartedProcessingMessage($order, $sellerId);
        }


        $commission = 0;
        if ($order) {
            $commission = $order->orderItems->sum('seller_commission');
        }

        $orderClaim = OrderClaim::create([
            'order_id' => $orderId,
            'seller_id' => $sellerId,
            'seller_commission' => $commission,
            'created_on_utc' => now()
        ]);


        $readableId = $orderClaim->order->readable_id;
        $assignedBy = $isAdmin ? 'administrator' : 'seller';
        Notification::send($orderClaim->seller->user, CustomNovaNotification::make()
            ->message("The $assignedBy assigned you an order ID:$readableId")
            ->action('View details', URL::remote(url("/admin/manage-order?orderId=$orderId")))
            ->type('info')
            ->openInNewTab()
        );


        $order = Order::with('orderItems.product')->find($orderId);
        if ($order) {
            $order->update([
                'status_id' => OrderStatus::where('system_name', 'processing')->first()->id
            ]);
            UpdateSellerOrdersListJob::dispatch($order, 'update');
        }

        return response()->json(['message' => 'Order successfully claimed']);
    }

    public function completeOrder(Request $request)
    {
        try {
            $orderId = $request->query('orderId');
            $seller = Seller::where('user_id', Auth::id())->first();
            $commission = Order::find($orderId)?->orderItems->sum('seller_commission') ?? 0;

            if ($orderId) {
                $order = Order::with('orderItems.product')->find($orderId);
                $sellerId = $seller?->id;
                $order->update(['status_id' => OrderStatus::where('system_name', 'done')->first()->id, 'done_at' => now()]);
                if ($order && $sellerId) {
                    SellerTransaction::insertTransaction($sellerId, $commission, 'Credit', 'Done');
                    UpdateSellerOrdersListJob::dispatch($order, 'update');
                    $this->messageService->sendOrderCompletedMessage($order, $seller);
                }

                return response()->json(['message' => 'Order completed']);
            }
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage()], 500);
        }
    }

    public function getSubSellers()
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = auth()->user();

        if ($user->isAdmin()) {
            $sellers = Seller::with(['orders'])->get();

            return response()->json($sellers->map(function ($seller) {
                return [
                    'id' => $seller->id,
                    'first_name' => $seller->first_name,
                    'last_name' => $seller->last_name,
                    'claimed_orders' => $seller->orders->pluck('id')
                ];
            }));
        }

        $seller = Seller::where('user_id', $user->id)->with('teamMembers')->first();

        if (!$seller) {
            return response()->json(['error' => 'Seller not found'], 404);
        }

        $teamMembers = collect([
            [
                'id' => $seller->id,
                'first_name' => $seller->first_name,
                'last_name' => $seller->last_name,
                'is_main_seller' => true,
            ]
        ])->merge($seller->teamMembers->map(function ($member) {
            return [
                'id' => $member->id,
                'first_name' => $member->first_name,
                'last_name' => $member->last_name,
                'is_main_seller' => false,
            ];
        }));

        return response()->json($teamMembers);
    }

    public function changeOrderStatus(Request $request)
    {
        $statusId = $request->get('statusId');
        $orderId = $request->get('orderId');

        $order = Order::findOrFail($orderId);

        $order->update(['status_id' => $statusId]);

        return response()->json(['message' => 'Order status updated successfully']);
    }

    public function sendOrderIssue(Request $request, $orderId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $issue = new OrderIssue();
        $issue->order_id = $orderId;
        $issue->user_id = auth()->id();
        $issue->message = $request->message;
        $issue->save();

        return response()->json(['message' => 'Issue reported successfully.'], 201);
    }
}
