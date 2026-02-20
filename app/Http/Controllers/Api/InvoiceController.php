<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function downloadInvoice($invoiceId)
    {
        $invoice = Invoice::with(['order.brand.city', 'order.brand.country', 'order.customer', 'order.orderItems.product'])->findOrFail($invoiceId);
        $products = $invoice->order->orderItems->map(function ($item) {
            return [
                'name' => $item->product->name,
                'quantity' => $item->qty,
                'customization' => $item->customization_form_content,
                'login' => json_decode($item->login_form_content, true),
                'icon' => $item->product->icon ?? asset('/images/product-default-logo.jpg'),
                'customizations' => $item->getSelectedCustomizationsArray(),
                'price' => round($item->total_price / $item->qty, 2),
                'total_price' => $item->total_price,
                'short_description' => $item->product->short_description,
                'product_price' => $item->product_price
            ];
        });

        $pdf = Pdf::loadView('invoices.pdf', ['invoice' => $invoice, 'products' => $products]);

        return $pdf->download('invoice_' . $invoice->invoice_number . '.pdf');
    }
}
