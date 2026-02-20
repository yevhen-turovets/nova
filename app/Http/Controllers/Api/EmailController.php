<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\EmailSendRequest;
use App\Models\Invoice;
use App\Models\OrderStatus;
use App\Services\EmailService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Models\EmailPlaceholder;
use App\Models\Order;
use App\Models\EmailTemplate;
use App\Models\SmtpAccount;
use Illuminate\Support\Facades\Storage;
use App\Helpers\CurrencyFormatter;

class EmailController extends Controller
{
    public function sendEmail(EmailSendRequest $request): JsonResponse
    {

        $emailData = $request->safe()->only('to', 'subject', 'body');

        $smtpAccount = SmtpAccount::first();

        $emailService = new EmailService($smtpAccount);

        $emailService->sendEmail(
            to: $emailData['to'],
            subject: $emailData['subject'],
            body: $emailData['body'],
            invoicePath: null
        );

        return response()->json(['message' => 'Email sent successfully!'], 200);
    }

    public function handleOrderStatusChange(Order $order, $newStatusId, Invoice $invoice = null)
    {
        $templates = EmailTemplate::whereHas('orderStatuses', function ($query) use ($newStatusId) {
            $query->where('order_status_id', $newStatusId);
        })->with('smtpAccount')->get();

        $newStatus = OrderStatus::find($newStatusId);

        $selectedTemplate = $this->selectTemplate($order, $templates);

        if ($selectedTemplate) {
            $emailService = new EmailService($selectedTemplate->smtpAccount);

            $orderData = [
                'number' => $order->id,
                'readable_id' => $order->readable_id,
                'date' => $order->ordered_at->format('Y-m-d'),
                'status' => $newStatus ? $newStatus->display_name : $order->status->display_name,
                'total' => CurrencyFormatter::formatPrice($order->total_amount, config('app.instance_currency')),
                'subtotal' => CurrencyFormatter::formatPrice($order->subtotal_price, config('app.instance_currency')),
                'tracking_link' => $order->referrer . '/order-tracking/' . $order->access_key_hash, // Add tracking link
                'tax_amount' => CurrencyFormatter::formatPrice($order->tax_amount, config('app.instance_currency')),
                'delivery_amount' => CurrencyFormatter::formatPrice($order->deliveryMethod->price, config('app.instance_currency')),
                'discount_amount' => CurrencyFormatter::formatPrice($order->discount_amount, config('app.instance_currency')),
                'payment_amount' => $order->payments()->latest()->first()?->amount ? CurrencyFormatter::formatPrice($order->payments()->latest()->first()?->amount, config('app.instance_currency')) : 0
            ];

            $customerData = $order->customer->toArray();
            $products = $order->orderItems->map(function ($item) {
                $productIcon = $item->product->icon;
                return [
                    'name' => $item->product->name,
                    'quantity' => $item->qty,
                    'customization' => $item->customization_form_content,
                    'login' => json_decode($item->login_form_content, true),
                    'icon' => $productIcon ? asset("/storage/$productIcon") : asset('/images/product-default-logo.jpg'),
                    'customizations' => $item->getSelectedCustomizationsArray(),
                    'price' => round($item->total_price / $item->qty, 2),
                    'total_price' => $item->total_price,
                    'short_description' => $item->product->short_description,
                    'product_price' => $item->product_price,
                ];
            });

            $order->refresh();
            $stockItems = $order->stocks->map(function ($item) {
                return [
                    'login' => $item->login,
                    'password' => $item->password,
                    'product_name' => $item->product->name
                ];
            });

            $brandData = $order->brand ? $order->brand->toArray() : [];

            $mergedData = array_merge(
                $orderData,
                $customerData,
                $brandData
            );

            if ($selectedTemplate->html_main_section) {
                $placeholdersDB = EmailPlaceholder::where('email_template_id', $selectedTemplate->id)->pluck('placeholder_code')->toArray();
                $title = $selectedTemplate->name;
                $discountAmount = is_numeric($orderData['discount_amount']) && $orderData['discount_amount'] > 0 ? $orderData['discount_amount'] : '-';
                $placeholders = [];

                $mergedData['title'] = $title;
                $mergedData['discountAmount'] = $discountAmount;
                $mergedData['logo'] = (!empty($mergedData['logo'])) ? $mergedData['logo'] : asset('/images/product-default-logo.jpg');
                $mergedData['admin_email'] = (!empty($mergedData['admin_email'])) ? $mergedData['admin_email'] : 'test@example.com';
                $mergedData['contact_number'] = (!empty($mergedData['contact_number'])) ? $mergedData['contact_number'] : '123-456-7890';

                if ($invoice) {
                    $pdf = Pdf::loadView('invoices.pdf', compact(['invoice', 'products']));
                    $pdf->save("uploads/invoice_$invoice->id.pdf", 'public');
                    $pdfPath = Storage::disk('public')->path("uploads/invoice_$invoice->id.pdf");
                }

                foreach ($placeholdersDB as $placeholder) {
                    $key = str_replace(['{{', '}}'], '', $placeholder);
                    $placeholders[$placeholder] = $mergedData[$key] ?? '';
                }

                $productsHtml = "<table class='products' role='presentation' border='0' cellpadding='0'
                    cellspacing='0' width='100%'
                    style='border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;'>";

                $stockItemsHtml = "<table class='products' role='presentation' border='0' cellpadding='0'
                    cellspacing='0' width='100%'
                    style='border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;'>";

                foreach ($products as $product) {
                    for ($i = 0; $i < $product['quantity']; $i++) {
                        $productPrice = CurrencyFormatter::formatPrice($product['product_price'], config('app.instance_currency'));
                        $productsHtml .= "
                        <tr>
                            <td class='img-col pb8' style='text-align: left; padding: 0; margin: 0; width: 88px; padding-bottom: 8px; vertical-align: top;'
                                width='88' valign='top' align='left'>
                                <div class='product-link'
                                    style='background: #ebebeb; border-radius: 8px; background: linear-gradient(90deg, rgba(235, 235, 235, 1) 12%, rgba(244, 244, 244, 1) 50%, rgba(235, 235, 235, 1) 100%);'>
                                    <a href='/' target='_blank'
                                        style='font-family: sans-serif; color: #0C52E9; text-decoration: underline; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>
                                        <img src='{$product['icon']}' width='88' height='88' alt=' ' class='img-responsive'
                                            style='display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiBzdHJva2U9IiM5RUE1QUQiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIiBjbGFzcz0ibHVjaWRlIGx1Y2lkZS1jYW1lcmEiPjxwYXRoIGQ9Ik0xNC41IDRoLTVMNyA3SDRhMiAyIDAgMCAwLTIgMnY5YTIgMiAwIDAgMCAyIDJoMTZhMiAyIDAgMCAwIDItMlY5YTIgMiAwIDAgMC0yLTJoLTNsLTIuNS0zeiIvPjxjaXJjbGUgY3g9IjEyIiBjeT0iMTMiIHI9IjMiLz48L3N2Zz4=); background-repeat: no-repeat; background-position: center; background-size: 50px;'>
                                    </a>
                                </div>
                            </td>
                            <td class='product-info' style='padding-left: 16px; vertical-align: top;' valign='top'>
                                <p class='mb0' style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;'>
                                    <strong>{$product['name']}</strong>
                                </p>";

                        if (!empty($product['customizations'])) {
                            $customizations = implode(', ', array_keys($product['customizations']));
                            $productsHtml .= "
                                        <p class='text-secondary'
                                        style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: #9ea5ad;'>
                                            Add-Ons Added: $customizations
                                        </p>";
                        }

                        $productsHtml .= "
                                </td>
                                <td class='product-price' style='vertical-align: top; width: 80px;' width='80' valign='top'>
                                    <p class='mb0 align-right'
                                    style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; text-align: right; margin-bottom: 0;'>
                                        <strong>$productPrice</strong>
                                    </p>";

                        if (!empty($product['customizations'])) {
                            $totalAddonsPrice = CurrencyFormatter::formatPrice(array_sum($product['customizations']), config('app.instance_currency'));
                            $productsHtml .= "
                                        <p class='mb0 align-right' style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; text-align: right; margin-bottom: 0;'>
                                            + $totalAddonsPrice
                                        </p>";
                        }

                        $productsHtml .= "
                                    </td>
                        </tr>";
                    }
                }

                foreach ($stockItems as $stockItem) {
                    $stockItemsHtml .= "
                    <tr>
                      <td>
                        <p class='mb0' style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;'>Product name</p>
                      </td>
                      <td style='text-align: right'>
                        <p class='mb0' style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;'>{$stockItem['product_name']}</p>
                      </td>
                    </tr>";

                    $stockItemsHtml .= "
                    <tr>
                      <td>
                        <p class='mb0' style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;'>Login</p>
                      </td>
                      <td style='text-align: right'>
                        <p class='mb0' style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;'>
                        {$stockItem['login']}
</p>
                      </td>
                    </tr>";

                    $stockItemsHtml .= "
                    <tr>
                      <td>
                        <p class='mb0' style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;'>Password</p>
                      </td>
                      <td style='text-align: right'>
                        <p class='mb0' style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;'>
                               {$stockItem['password']}
</p>
                      </td>
                    </tr>";

                }

                $productsHtml .= "</table>";
                $placeholders['{{products_loop}}'] = $productsHtml;

                $stockItemsHtml .= "</table>";
                $placeholders['{{stocks_loop}}'] = $stockItemsHtml;

                $fullHtmlContent = $selectedTemplate->html_heading . $selectedTemplate->html_main_section . $selectedTemplate->html_bottom_section;

                $htmlContent = str_replace(array_keys($placeholders), array_values($placeholders), $fullHtmlContent);

                $emailService->dispatchEmail(
                    to: $order->customer->email,
                    subject: $selectedTemplate->email_subject,
                    body: $htmlContent,
                    invoicePath: $pdfPath ?? null
                );
            } else {
                return response()->json(['message' => 'Email template does not exist'], 500);
            }
        }
    }

    private function selectTemplate(Order $order, $templates)
    {
        $maxPoints = 0;
        $selectedTemplate = null;

        foreach ($templates as $template) {
            $points = 0;

            $categoryIds = $order->orderItems->pluck('product.categories')->flatten()->pluck('id')->unique();
            $restrictedCategoryIds = $template->categories->pluck('id')->toArray();
            if (!empty(array_intersect($categoryIds->toArray(), $restrictedCategoryIds))) {
                $points++;
            }

            $productIds = $order->orderItems->pluck('product_id')->toArray();
            $restrictedProductIds = $template->products->pluck('id')->toArray();
            if (!empty(array_intersect($productIds, $restrictedProductIds))) {
                $points++;
            }

            if (empty($restrictedCategoryIds) && empty($restrictedProductIds)) {
                $points++;
            }

            if ($points > $maxPoints || ($points == $maxPoints && $selectedTemplate && $template->created_at > $selectedTemplate->created_at)) {
                $maxPoints = $points;
                $selectedTemplate = $template;
            }
        }

        return $selectedTemplate;
    }

    public function dispatchEmail(EmailSendRequest $request): JsonResponse
    {

        $emailData = $request->safe()->only('to', 'subject', 'body');

        $smtpAccount = SmtpAccount::first();

        $emailService = new EmailService($smtpAccount);

        $emailService->dispatchEmail(
            to: $emailData['to'],
            subject: $emailData['subject'],
            body: $emailData['body'],
            invoicePath: null
        );

        return response()->json(['message' => 'Email scheduled successfully!'], 200);
    }

    public function showSetNewPasswordPage()
    {
        return view("auth/passwords/reset");
    }

    public function getPlaceholders($id)
    {
        return EmailPlaceholder::where('email_template_id', $id)->get();
    }
}
