<?php

namespace App\Http\Controllers\Api;

use App\Events\UpdateUnreadMessagesCount;
use App\Helpers\CurrencyFormatter;
use App\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use App\Jobs\UpdateUnreadMessageCountJob;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Message;
use App\Models\OrderClaim;
use App\Models\Seller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderMessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // Eager load orders with customers, messages (with sellers), and order items (with product names)
        $sellerId = $request->input('seller_id');
        $seller = Seller::find($sellerId);
        $isSuperSeller = $seller?->works_for_supplier_id === null;

        $orders = Order::with(['customer', 'orderItems.product', 'orderClaims.seller'])->when($sellerId, function ($query, $id) {
            return $query->whereRelation('orderClaims.seller', 'id', $id);
        })
            ->whereHas('messages')
            ->get()
            ->filter(function ($order) use ($sellerId, $isSuperSeller) {
                return OrderClaim::checkOrderStatus($order->id, $sellerId, $isSuperSeller) === 'Claimed';
            })
            ->values();


        // Map through orders and include product names in the response
        $orders = $orders->map(function ($order) use ($sellerId) {
            $order->products = $order->orderItems->map(function ($orderItem) {
                return $orderItem->product->name; // Assuming 'name' is the column in the 'products' table
            });
            $order->last_message = $order->lastMessage();

            $order->unread_seller_messages_count = $order->unreadSellerMessages($sellerId)->count();

            return $order;
        });


        return response()->json($orders);
    }

    // Fetch a single order's details by its ID
    public function show(Request $request, $orderId): JsonResponse
    {
        $page = $request->input('page', 1);
        $to = $request->input('to', 'seller');
        $sellerId = $request->input('seller_id');
        // Fetch the order with related data like customer, messages, orderItems, and products
        $order = Order::with(['customer', 'orderItems.product', 'orderClaims.seller'])
            ->where('id', $orderId)
            ->first();

        $messages = $order->messages()->with(['seller', 'customer', 'brand.admin'])->orderBy('created_at', 'desc')->paginate(10);

        $isLastPage = (int)$page >= $messages->lastPage();

        // Check if the order exists
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($to === 'seller' && $sellerId) {
            $order->unreadSellerMessages($sellerId)->update(['read_at' => now()]);
            $seller = Seller::findOrFail($sellerId);
            $unreadCount = $seller->unreadMessages()->count();
            UpdateUnreadMessageCountJob::dispatch($seller->user_id, $unreadCount);
        }

        $transformedMessages = $messages->getCollection()->map(function ($message) {
            return [
                'id' => $message->id,
                'type' => $message->type,
                'file_name' => $message->file_name,
                'file_path' => $message->file_path,
                'file_size' => $message->file_size,
                'content' => $message->content,
                'created_at' => $message->created_at,
                'customer' => $message->customer,
                'seller' => $message->seller,
                'brand' => $message->brand ? [
                    'name' => $message->brand->business_name,
                    'logo' => $message->brand->logo_small,
                    'admin' => $message->brand->admin,
                ] : null,
                'seller_id' => $message->seller?->id,
                'customer_id' => $message->customer_id,
                'brand_id' => $message->brand_id,
                'sent_from_id' => $message->sent_from_id,
                'sent_from_user' => $message->sentFromUser
            ];
        });

        if ($page > 1) {
            return response()->json([
                'messages' => $transformedMessages,
                'is_last_page' => $isLastPage
            ]);
        }

        $countryCode = $order->customer?->country ? strtolower($order->customer->country) : null;

        // Format the response data
        $responseData = [
            'id' => $order->id,
            'readable_id' => $order->readable_id,
            'ordered_at' => $order->ordered_at,
            'total_amount' => CurrencyFormatter::formatPrice($order->total_amount, config('app.instance_currency')),
            'discount' => $order->discount,
            'customer' => $order->customer,
            'status' => $order->status,
            'country_flag' => $countryCode ? "https://flagcdn.com/w40/$countryCode.jpg" : null,
            'seller' => $order->sellers()->latest('created_on_utc')->first(),
            'brand' => $order->brand ? [
                'id' => $order->brand->id,
                'name' => $order->brand->business_name,
                'logo' => $order->brand->logo_small,
                'admin' => $order->brand->admin,
            ] : null,
            'order_items' => $order->orderItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product' => $item->product->name,
                    'quantity' => $item->qty,
                    'price' => $item->product->price,
                ];
            }),
            'last_message' => [
                'content' => $transformedMessages->isEmpty() ? 'No messages yet.' : $transformedMessages->last()['content'] ?? 'No messages yet.',
                'time' => $transformedMessages->isEmpty() ? null : $transformedMessages->last()['created_at'] ?? null
            ],
            'messages' => $transformedMessages,
        ];


        return response()->json($responseData);
    }


    public function sendMessage(Request $request)
    {
        $message = new Message();
        $message->order_id = $request->order_id;
        $message->seller_id = $request->seller_id;
        $message->customer_id = $request->customer_id;
        $message->content = $request->content;
        $message->created_at = now();
        $message->updated_at = now();
        $message->save();
        $customer = Customer::where('id', $request->customer_id)->first();


        return response()->json(['id' => $message->id, 'message' => 'Message sent successfully!'], 200);
    }
}
