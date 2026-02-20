<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;
use App\Models\SmtpAccount;
use App\Models\OrderStatus;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\File;

class EmailTemplateSeeder extends Seeder
{
    public function run()
    {
        $smtpAccount = SmtpAccount::first();
        $orderStatuses = OrderStatus::all();


        $cancelledOrderStatuses = $orderStatuses->filter(function ($orderStatus) {
            return in_array($orderStatus->system_name, ['canceled_by_customer', 'canceled_by_store']);
        });

        $processedOrderStatuses = $orderStatuses->filter(function ($orderStatus) {
            return in_array($orderStatus->system_name, ['processing']);
        });

        $placedOrderStatuses = $orderStatuses->filter(function ($orderStatus) {
            return in_array($orderStatus->system_name, ['new']);
        });

        $paymentFailureOrderStatuses = $orderStatuses->filter(function ($orderStatus) {
            return in_array($orderStatus->system_name, ['payment_failure']);
        });

        $successOrderStatus = $orderStatuses->filter(function ($orderStatus) {
            return in_array($orderStatus->system_name, ['done']);
        });

        $changedOrderStatuses = $orderStatuses->filter(function ($orderStatus) {
            return in_array($orderStatus->system_name, ['payment_in_progress', 'processing', 'needs_customer_input']);
        });

        $autoProcessingStatus = $orderStatuses->filter(function ($orderStatus) {
            return in_array($orderStatus->system_name, ['auto_processing']);
        });

        $templateBasic = EmailTemplate::create([
            'name' => 'Basic Template with Order Details',
            'active' => true,
            'smtp_account_id' => $smtpAccount->id,
            'depth' => '0',
        ]);

        $templateMinimal = EmailTemplate::create([
            'name' => 'Minimal Template',
            'active' => true,
            'smtp_account_id' => $smtpAccount->id,
            'depth' => '0',
        ]);

        $templatePayment = EmailTemplate::create([
            'name' => 'Template with Payment Details',
            'active' => true,
            'smtp_account_id' => $smtpAccount->id,
            'depth' => '0',
        ]);

        $templateBasic->update(['sort_index' => $templateBasic->id]);
        $templateMinimal->update(['sort_index' => $templateMinimal->id]);
        $templatePayment->update(['sort_index' => $templatePayment->id]);

        $templates = [
            [
                'name' => 'Thank you for your order!',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your order placed successfully',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => $placedOrderStatuses,
                'html_main_section' => '<table role="presentation" class="main"
                        style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;"
                        width="100%">
                        <tr>
                            <td>
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                    style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                    <tr>
                                        <td>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Dear <strong>{{first_name}} {{last_name}}</strong>,
                                            </p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Thank you for choosing DemoSuite! We are excited to confirm that your order has been successfully placed.
                                            </p>

                                            <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;"
                                                role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                <tr>
                                                    <td>
                                                        <h2 class="align-center"
                                                            style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                                            Order Details</h2>
                                                        <hr style="margin-bottom: 16px">
                                                        <p class="mb0"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                            <strong>Order Number:</strong> {{readable_id}}</p>
                                                        <p class="mb24"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                            <strong>Item(s) Purchased:</strong></p>
                                                        <table class="products" role="presentation" border="0" cellpadding="0"
                                                            cellspacing="0" width="100%"
                                                            style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                                        {{products_loop}}

                                                        </table>
                                                        <hr style="margin-bottom: 16px">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h2 class="align-center"
                                                            style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                                            Payment Details</h2>
                                                        <table class="payment-info" role="presentation" border="0" cellpadding="0"
                                                            cellspacing="0" width="100%"
                                                            style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                                            <tr>
                                                                <td>
                                                                    <p class="mb0"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                        Subtotal</p>
                                                                </td>
                                                                <td style="text-align: right">
                                                                    <p class="mb0"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                        {{subtotal}}</p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <p class="mb0"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                        Tax</p>
                                                                </td>
                                                                <td style="text-align: right">
                                                                    <p class="mb0"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                        {{tax_amount}}</p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <p class="mb0"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                        Shipping fee</p>
                                                                </td>
                                                                <td style="text-align: right">
                                                                    <p class="mb0"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                        {{delivery_amount}}</p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <p class="mb0 pb16"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0; padding-bottom: 16px;">
                                                                        Discount</p>
                                                                </td>
                                                                <td style="text-align: right">
                                                                    <p class="mb0 pb16"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0; padding-bottom: 16px;"></p>
                                                                </td>{{discountAmount}}
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;">
                                                                        <strong>Total price</strong></h3>
                                                                </td>
                                                                <td>
                                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;">
                                                                        <strong>{{total}}</strong></h3>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <p class="mb0"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                        <strong>Payment card</strong></p>
                                                                </td>
                                                                <td style="text-align: right">
                                                                    <p class="mb0"
                                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                        <strong>**** **** **** 1234</strong></p>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                        <hr style="margin: 0, pading:0">
                                                    </td>
                                                </tr>
                                            </table>

                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Your satisfaction is our top priority, and we’re currently processing your order.</p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                If you have any questions about your order or need assistance, feel free to reach out to
                                                us.
                                            </p>

                                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                class="btn btn-primary"
                                                style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%;"
                                                width="100%">
                                                <tbody>
                                                <tr>
                                                    <td class="pb16" align="center" style="padding-bottom: 16px;">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                            style="border-collapse: separate; min-width: auto; width: auto;"
                                                            width="auto">
                                                            <tbody>
                                                            <tr>
                                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                                    bgcolor="#ffffff" align="center"><a href="https://postdrop.io"
                                                                                                        target="_blank"
                                                                                                        style="border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Manage
                                                                        Order</a></td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <p class="align-center"
                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">
                                                Hope you come back soon!</p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>',
                'depth' => $templateBasic->depth + 1,
                'parent_id' => $templateBasic->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Thank you for your order!',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your order paid successfully',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => $successOrderStatus,
                'depth' => $templateBasic->depth + 1,
                'parent_id' => $templateBasic->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_main_section' => '<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
                                <tr>
                                    <td>
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                            style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                            <tr>
                                                <td>
                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        Dear <strong>{{first_name}} {{last_name}}</strong>,
                                                    </p>
                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        We are pleased to inform you that your order
                                                        <strong>{{readable_id}}</strong> has been paid successfully! Thank you for
                                                        your purchase.
                                                    </p>

                                                    <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;"
                                                        role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                        <tr>
                                                            <td>
                                                                <h2 class="align-center"
                                                                    style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                                                    Order Details</h2>
                                                                <hr style="margin-bottom: 16px">
                                                                <p class="mb0"
                                                                style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                    <strong>Order Number:</strong> {{readable_id}}</p>
                                                                <p class="mb24"
                                                                style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                                    <strong>Items Purchased:</strong></p>
                                                                <table class="products" role="presentation" border="0" cellpadding="0"
                                                                    cellspacing="0" width="100%"
                                                                    style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                                                    {{products_loop}}
                                                                </table>
                                                                <hr style="margin-bottom: 16px">
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <h2 class="align-center"
                                                                    style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                                                    Payment Details</h2>
                                                                <table class="payment-info" role="presentation" border="0" cellpadding="0"
                                                                    cellspacing="0" width="100%"
                                                                    style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                                                    <tr>
                                                                        <td>
                                                                            <p class="mb0"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                                Subtotal</p>
                                                                        </td>
                                                                        <td style="text-align: right">
                                                                            <p class="mb0"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                                {{subtotal}}</p>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <p class="mb0"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                                Tax</p>
                                                                        </td>
                                                                        <td style="text-align: right">
                                                                            <p class="mb0"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                                {{tax_amount}}</p>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                                Shipping fee</p>
                                                                        </td>
                                                                        <td style="text-align: right">
                                                                            <p class="mb0"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                                {{delivery_amount}}</p>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <p class="mb0 pb16"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0; padding-bottom: 16px;">Discount</p>
                                                                        </td>
                                                                        <td style="text-align: right">
                                                                            <p class="mb0 pb16"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0; padding-bottom: 16px;">{{discountAmount}}</p>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;">
                                                                                <strong>Total price</strong></h3>
                                                                        </td>
                                                                        <td>
                                                                            <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;">
                                                                                <strong>{{total}}</strong></h3>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <p class="mb0"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                                <strong>Payment card</strong></p>
                                                                        </td>
                                                                        <td style="text-align: right">
                                                                            <p class="mb0"
                                                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                                <strong>**** **** **** 1234</strong></p>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <hr style="margin: 0, pading:0">
                                                            </td>
                                                        </tr>
                                                    </table>

                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        Your order is now being processed, and we will notify you once it has shipped. You can
                                                        track the status of your order through your account on our website.</p>
                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        Estimated delivery time <strong>1-24 hours<strong>.</p>
                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        If you have any questions about your order or need assistance, feel free to reach out to
                                                        us.</p>

                                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                        class="btn btn-primary"
                                                        style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%;"
                                                        width="100%">
                                                        <tbody>
                                                        <tr>
                                                            <td class="pb16" align="center" style="padding-bottom: 16px;">
                                                                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                                    style="border-collapse: separate; min-width: auto; width: auto;"
                                                                    width="auto">
                                                                    <tbody>
                                                                    <tr>
                                                                        <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                                            bgcolor="#ffffff" align="center"><a href="https://postdrop.io"
                                                                                                                target="_blank"
                                                                                                                style="border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact us</a></td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>

                                                    <p class="align-center"
                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">
                                                        Thank you for choosing us!</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
            ',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Invitation to join a team',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Invitation To Join A Team',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => [],
                'html_main_section' => '<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
                    <tr>
                        <td>
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                <tr>
                                    <td>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                                            Dear <strong>{{sellerName}}</strong>,
                                        </p>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                                            The owner of the team <strong>{{teamName}}</strong> has invited you to join their team.
                                        </p>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                                            A new user account has been created for you. To set your password, please click the link below:
                                        </p>
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                                            <tbody>
                                                <tr>
                                                    <td align="center">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center">
                                                                        <a href="{{setPassLink}}" target="_blank" style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #D41F79; border-color: #D41F79; color: #ffffff;" class="hover:bg-[#C5126B]">
                                                                            Set New Password
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;"></p>

                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center; color: rgb(85, 85, 85);">
                                            If you did not request this invitation, please ignore this email.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>',
                'depth' => $templateBasic->depth + 1,
                'parent_id' => $templateBasic->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Inviting a new admin',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Inviting A New Admin',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => [],
                'html_main_section' => '<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
                    <tr>
                        <td>
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                <tr>
                                    <td>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                                            Dear <strong>{{adminName}}</strong>,
                                        </p>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                                            A new admin account has been created for you. To set your password, please click the link below:
                                        </p>
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                                            <tbody>
                                                <tr>
                                                    <td align="center">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center">
                                                                        <a href="{{setPassLink}}" target="_blank" style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;" class="hover:bg-[#0a4ad5]">
                                                                            Set New Password
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;"></p>

                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center; color: rgb(85, 85, 85);">
                                            If you did not request this invitation, please ignore this email.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>',
                'depth' => $templateBasic->depth + 1,
                'parent_id' => $templateBasic->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Inviting a new seller',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Inviting A New Seller',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => [],
                'html_main_section' => '<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
                    <tr>
                        <td>
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                <tr>
                                    <td>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                                            Dear <strong>{{sellerName}}</strong>,
                                        </p>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                                            A new seller account has been created for you. To set your password, please click the link below:
                                        </p>
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                                            <tbody>
                                                <tr>
                                                    <td align="center">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center">
                                                                        <a href="{{setPassLink}}" target="_blank" style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #D41F79; border-color: #D41F79; color: #ffffff;" class="hover:bg-[#D41F79]">
                                                                            Set New Password
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;"></p>

                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center; color: rgb(85, 85, 85);">
                                            If you did not request this invitation, please ignore this email.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>',
                'depth' => $templateBasic->depth + 1,
                'parent_id' => $templateBasic->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Issues with Fulfilling Your Order',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Issues with Fulfilling Your Order',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => [],
                'depth' => $templateMinimal->depth + 1,
                'parent_id' => $templateMinimal->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_main_section' => '<table role="presentation" border="0" cellpadding="0" cellspacing="0"
                            style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td>
                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                        Dear <strong>{{first_name}} {{last_name}}</strong>,</p>
                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                        We hope this message finds you well. We are writing to inform you about an issue we encountered
                                        while processing your recent order <strong>{{readable_id}}</strong>.
                                    </p>
                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                        Unfortunately, there <strong>has been a delay in fulfilling your order</strong> due to [brief explanation of the issue]. We sincerely apologize for any inconvenience this may cause.
                                    </p>

                                    <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;"
                                        role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td>
                                                <h2 class="align-center"
                                                    style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                                    Current status</h2>
                                                <hr style="margin-bottom: 16px">
                                                <p class="mb0"
                                                style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                    <strong>Order Number:</strong> {{readable_id}}</p>
                                                <p class="mb24"
                                                style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;">
                                                    <strong>Affected Item(s):</strong></p>
                                                <table class="products" role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                    width="100%"
                                                    style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                                    {{products_loop}}
                                                </table>
                                                <hr style="margin-bottom: 16px">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table class="payment-info" role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                    width="100%" style="border-collapse: separate; min-width: 100%; width: 100%;">
                                                    <tr>
                                                        <td>
                                                            <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;">
                                                                <strong>Estimated Resolution Time:</strong></h3>
                                                        </td>
                                                        <td>
                                                            <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;">
                                                                <strong>6-12 Hours</strong></h3>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>

                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                        Rest assured, we are actively working to resolve this issue and will keep you updated on the
                                        progress. If you would like to modify or cancel your order, please reach out to our customer
                                        support team, and they will be happy to assist you.
                                    </p>

                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary"
                                        style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;"
                                        width="100%">
                                        <tbody>
                                        <tr>
                                            <td align="center">
                                                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                    style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                                    <tbody>
                                                    <tr>
                                                        <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                            bgcolor="#ffffff" align="center"><a href="https://postdrop.io" target="_blank"
                                                                                                style="border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact
                                                                us</a></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>

                                    <p class="align-center"
                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">
                                        Thank you for your attention to this issue!</p>
                                </td>
                            </tr>
                        </table>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Your Order Has Been Canceled',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your Order Has Been Canceled',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => $cancelledOrderStatuses,
                'depth' => $templateMinimal->depth + 1,
                'parent_id' => $templateMinimal->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>
                ',
                'html_main_section' => '<table role="presentation" class="main"
                        style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;"
                        width="100%">
                        <tr>
                            <td>
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                    style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                    <tr>
                                        <td>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Dear <strong>{{first_name}} {{last_name}}</strong>,
                                            </p>
                                            <p class="mb24"
                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;">
                                                We regret to inform you that your order <strong>{{readable_id}}</strong>
                                                has been canceled. Unfortunately, we were unable to complete the order due to [reason for cancellation, e.g., stock unavailability, payment issues, etc.].
                                            </p>

                                            <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;"
                                                role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                <tr>
                                                    <td>
                                                        <h2 class="align-center"
                                                            style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                                            Order details:</h2>
                                                        <hr style="margin-bottom: 16px">
                                                        <p class="mb0"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                            <strong>Order Number:</strong> {{readable_id}}</p>
                                                        <p class="mb24"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;">
                                                            <strong>Item(s) Purchased:</strong></p>
                                                            {{products_loop}}
                                                        <hr style="margin-bottom: 16px">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <table class="total" role="presentation" border="0" cellpadding="0"
                                                            cellspacing="0" width="100%"
                                                            style="border-collapse: separate; min-width: 100%; width: 100%;">
                                                            <tr>
                                                                <td>
                                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;">
                                                                        <strong>Total Amount:</strong></h3>
                                                                </td>
                                                                <td>
                                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;">
                                                                        <strong>{{total}}</strong></h3>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>

                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Since your payment was processed, we have initiated a <strong>full refund of
                                                    {{total}}</strong>. The funds will be returned to your original
                                                payment method within <strong>3 business days</strong> .
                                            </p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                If this was an error or if you wish to place a new order, please feel free to contact us or visit our website.
                                            </p>

                                            <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                For any questions or assistance, our customer support team is available for you:
                                            </p>

                                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                class="btn btn-primary"
                                                style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;"
                                                width="100%">
                                                <tbody>
                                                <tr>
                                                    <td align="center">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                            style="border-collapse: separate; min-width: auto; width: auto;"
                                                            width="auto">
                                                            <tbody>
                                                            <tr>
                                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                                    bgcolor="#ffffff" align="center">
                                                                    <a href="https://postdrop.io" target="_blank"
                                                                    style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact
                                                                        Us
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                <div>
                                    <table class="apologize" role="presentation" border="0" cellpadding="0" cellspacing="0"
                                        style="border-collapse: separate; min-width: 100%; width: 100%; display: flex; justify-content: center; align-items: center;"
                                        width="100%">
                                        <tr>
                                            <td class="align-center" style="text-align: center;" align="center">
                                                <p class="apologize-text"
                                                style="font-family: sans-serif; font-weight: normal; margin: 0; margin-bottom: 15px; max-width: 18rem; font-size: 12px;">
                                                    We sincerely apologize for any inconvenience caused and hope to serve you in the future.</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </table>
                ',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Your Order Has Been Processed!',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your Order Has Been Processed!',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => $processedOrderStatuses,
                'html_main_section' => '<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
                                    <tr>
                                        <td>
                                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                                <tr>
                                                    <td>
                                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Dear <strong>{{first_name}} {{last_name}}</strong>,</p>
                                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                            We are excited to let you know that your order <strong>{{readable_id}}</strong>
                                                            has been successfully processed! Thank you for choosing us.
                                                        </p>


                                                        <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                            <tr>
                                                                <td>
                                                                    <h2 class="align-center" style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">Order details:</h2>
                                                                    <hr style="margin-bottom: 16px">
                                                                    <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;"><strong>Order Number:</strong> {{readable_id}}</p>
                                                                    <p class="mb24" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;"><strong>Item(s) Purchased:</strong></p>
                                                                    <table class="products" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                                                        {{products_loop}}
                                                                    </table>
                                                                    <hr style="margin-bottom: 16px">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td>
                                                                    <table class="total" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: separate; min-width: 100%; width: 100%;">
                                                                        <tr>
                                                                            <td>
                                                                                <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;"><strong>Total Amount:</strong></h3>
                                                                            </td>
                                                                            <td>
                                                                                <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;"><strong>{{total}}</strong></h3>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">ETA:</p>
                                                                            </td>
                                                                            <td>
                                                                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0; text-align: right;">1-24 Hours</p>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </table>

                                                        <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                            Please note that your access will be available within the next 1-24 hours. If you have any questions or need assistance in the meantime, please feel free to reach out to our customer support team. We are here to help!
                                                        </p>

                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                                                            <tbody>
                                                            <tr>
                                                                <td align="center">
                                                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                                                        <tbody>
                                                                        <tr>
                                                                            <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center"><a href="https://postdrop.io" target="_blank" style="border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Go to your order</a></td>
                                                                        </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>

                                                        <p class="align-center" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">Thank you for being a valued customer!</p>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            ',
                'depth' => $templateMinimal->depth + 1,
                'parent_id' => $templateMinimal->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Your order status has been changed!',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your order status has been changed!',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => $changedOrderStatuses,
                'html_main_section' => '<table role="presentation" class="main"
                                style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;"
                                width="100%">
                                <tr>
                                    <td>
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                            style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                            <tr>
                                                <td>
                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        Dear <strong>{{first_name}} {{last_name}}</strong>,
                                                    </p>
                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        We wanted to inform you that the status of your order
                                                        <strong>{{readable_id}}</strong> has been updated to
                                                        <strong>{{status}}</strong>.
                                                        <x>
                                                        </x>
                                                    </p>
                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        You can view the latest details of your order by visiting the following link:
                                                        <!-- <a>[Order Details Link]</a> -->
                                                    </p>
                                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                        class="btn btn-primary"
                                                        style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;"
                                                        width="100%">
                                                        <tbody>
                                                        <tr>
                                                            <td align="center">
                                                                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                                    style="border-collapse: separate; min-width: auto; width: auto;"
                                                                    width="auto">
                                                                    <tbody>
                                                                    <tr>
                                                                        <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                                            bgcolor="#ffffff" align="center">
                                                                            <a href="{{tracking_link}}" target="_blank"
                                                                            style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Check
                                                                                Order Details
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;"></p>

                                                    <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        If you have any questions or need further assistance, feel free to contact our customer
                                                        support
                                                        team at {{admin_email}} or call us at {{contact_number}}.
                                                    </p>

                                                    <p class="align-center"
                                                    style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">
                                                        Thank you for shopping with us!</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>',
                'depth' => $templateMinimal->depth + 1,
                'parent_id' => $templateMinimal->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Some problems with payment for your order',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Some problems with payment for your order',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => $paymentFailureOrderStatuses,
                'depth' => $templateMinimal->depth + 1,
                'parent_id' => $templateMinimal->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>
                ',
                'html_main_section' => '<table role="presentation" class="main"
                        style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;"
                        width="100%">
                        <tr>
                            <td>
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                    style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                    <tr>
                                        <td>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Dear <strong>{{first_name}} {{last_name}}</strong>,
                                            </p>
                                            <p class="mb24"
                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;">
                                                We regret to inform you that your order <strong>{{readable_id}}</strong>
                                                has been canceled. Unfortunately, we were unable to complete the order due to [reason for cancellation, e.g., stock unavailability, payment issues, etc.].
                                            </p>

                                            <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;"
                                                role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                <tr>
                                                    <td>
                                                        <h2 class="align-center"
                                                            style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                                            Order details:</h2>
                                                        <hr style="margin-bottom: 16px">
                                                        <p class="mb0"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                            <strong>Order Number:</strong> {{readable_id}}</p>
                                                        <p class="mb24"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;">
                                                            <strong>Item(s) Purchased:</strong></p>
                                                            {{products_loop}}
                                                        <hr style="margin-bottom: 16px">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <table class="total" role="presentation" border="0" cellpadding="0"
                                                            cellspacing="0" width="100%"
                                                            style="border-collapse: separate; min-width: 100%; width: 100%;">
                                                            <tr>
                                                                <td>
                                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;">
                                                                        <strong>Total Amount:</strong></h3>
                                                                </td>
                                                                <td>
                                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;">
                                                                        <strong>{{total}}</strong></h3>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>

                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Since your payment was processed, we have initiated a <strong>full refund of
                                                    {{total}}</strong>. The funds will be returned to your original
                                                payment method within <strong>3 business days</strong> .
                                            </p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                If this was an error or if you wish to place a new order, please feel free to contact us or visit our website.
                                            </p>

                                            <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                For any questions or assistance, our customer support team is available for you:
                                            </p>

                                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                class="btn btn-primary"
                                                style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;"
                                                width="100%">
                                                <tbody>
                                                <tr>
                                                    <td align="center">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                            style="border-collapse: separate; min-width: auto; width: auto;"
                                                            width="auto">
                                                            <tbody>
                                                            <tr>
                                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                                    bgcolor="#ffffff" align="center">
                                                                    <a href="https://postdrop.io" target="_blank"
                                                                    style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact
                                                                        Us
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                <div>
                                    <table class="apologize" role="presentation" border="0" cellpadding="0" cellspacing="0"
                                        style="border-collapse: separate; min-width: 100%; width: 100%; display: flex; justify-content: center; align-items: center;"
                                        width="100%">
                                        <tr>
                                            <td class="align-center" style="text-align: center;" align="center">
                                                <p class="apologize-text"
                                                style="font-family: sans-serif; font-weight: normal; margin: 0; margin-bottom: 15px; max-width: 18rem; font-size: 12px;">
                                                    We sincerely apologize for any inconvenience caused and hope to serve you in the future.</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </table>
                ',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Some problems with your payment',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your Payment Has Been Refunded',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => [],
                'depth' => $templateMinimal->depth + 1,
                'parent_id' => $templateMinimal->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>
                ',
                'html_main_section' => '<table role="presentation" class="main"
                        style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;"
                        width="100%">
                        <tr>
                            <td>
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                    style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                    <tr>
                                        <td>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Dear <strong>{{first_name}} {{last_name}}</strong>,
                                            </p>
                                            <p class="mb24"
                                            style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;">
                                                We regret to inform you that your order <strong>{{readable_id}}</strong>
                                                has been canceled. Unfortunately, we were unable to complete the order due to [reason for cancellation, e.g., stock unavailability, payment issues, etc.].
                                            </p>

                                            <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;"
                                                role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                <tr>
                                                    <td>
                                                        <h2 class="align-center"
                                                            style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                                            Order details:</h2>
                                                        <hr style="margin-bottom: 16px">
                                                        <p class="mb0"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                            <strong>Order Number:</strong> {{readable_id}}</p>
                                                        <p class="mb24"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;">
                                                            <strong>Item(s) Purchased:</strong></p>
                                                            {{products_loop}}
                                                        <hr style="margin-bottom: 16px">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <table class="total" role="presentation" border="0" cellpadding="0"
                                                            cellspacing="0" width="100%"
                                                            style="border-collapse: separate; min-width: 100%; width: 100%;">
                                                            <tr>
                                                                <td>
                                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;">
                                                                        <strong>Total Amount:</strong></h3>
                                                                </td>
                                                                <td>
                                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;">
                                                                        <strong>{{total}}</strong></h3>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>

                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                Since your payment was processed, we have initiated a <strong>full refund of
                                                    {{total}}</strong>. The funds will be returned to your original
                                                payment method within <strong>3 business days</strong> .
                                            </p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                If this was an error or if you wish to place a new order, please feel free to contact us or visit our website.
                                            </p>

                                            <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                For any questions or assistance, our customer support team is available for you:
                                            </p>

                                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                class="btn btn-primary"
                                                style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;"
                                                width="100%">
                                                <tbody>
                                                <tr>
                                                    <td align="center">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                                            style="border-collapse: separate; min-width: auto; width: auto;"
                                                            width="auto">
                                                            <tbody>
                                                            <tr>
                                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                                    bgcolor="#ffffff" align="center">
                                                                    <a href="https://postdrop.io" target="_blank"
                                                                    style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact
                                                                        Us
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                <div>
                                    <table class="apologize" role="presentation" border="0" cellpadding="0" cellspacing="0"
                                        style="border-collapse: separate; min-width: 100%; width: 100%; display: flex; justify-content: center; align-items: center;"
                                        width="100%">
                                        <tr>
                                            <td class="align-center" style="text-align: center;" align="center">
                                                <p class="apologize-text"
                                                style="font-family: sans-serif; font-weight: normal; margin: 0; margin-bottom: 15px; max-width: 18rem; font-size: 12px;">
                                                    We sincerely apologize for any inconvenience caused and hope to serve you in the future.</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </table>
                ',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Your Order Has Been Auto Processed!',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your Order Has Been Auto Processed!',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => $autoProcessingStatus,
                'html_main_section' => '<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
                                    <tr>
                                        <td>
                                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                                <tr>
                                                    <td>
                                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Dear <strong>{{first_name}} {{last_name}}</strong>,</p>
                                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                            We are excited to let you know that your order <strong>{{readable_id}}</strong>
                                                            has been successfully auto processed! Thank you for choosing us.
                                                        </p>


                                                        <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                            <tr>
                                                                <td>
                                                                    <h2 class="align-center" style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">Stock details:</h2>
                                                                    <hr style="margin-bottom: 16px">
                                                                    <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;"><strong>Order Number:</strong> {{readable_id}}</p>
                                                                    <table class="products" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                                                        {{stocks_loop}}
                                                                    </table>
                                                                    <hr style="margin-bottom: 16px">
                                                                </td>
                                                            </tr>


                                                        </table>

                                                        <p class="align-center" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">Thank you for being a valued customer!</p>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            ',
                'depth' => $templateMinimal->depth + 1,
                'parent_id' => $templateMinimal->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Some issue with your payment',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your Payment Has Some Issue',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => [],
                'html_main_section' => '<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
                        <tr>
                            <td>
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                    <tr>
                                        <td>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Dear <strong>{{first_name}} {{last_name}}</strong>,</p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">We hope this message finds you well. We are reaching out regarding a payment issue that has occurred with your recent order <strong>{{readable_id}}</strong>.
                                            </p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Unfortunately, we were unable to process your payment successfully.
                                            </p>

                                            <hr class="mb24" style="margin-bottom: 24px;">

                                            <table style="border-collapse: separate; min-width: 100%; width: 100%; margin: 0;" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                <tr>
                                                    <td class="pb24" style="padding-bottom: 24px;">
                                                        <h3 class="mb16" style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; margin-bottom: 16px;"><strong>To resolve this issue, please take the following steps:</strong></h3>
                                                        <ol style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin-bottom: 15px; margin: 0;">
                                                            <li><strong>Check Your Payment Information:</strong> Ensure that your payment details are accurate and up to date.</li>
                                                            <li><strong>Retry Your Payment:</strong> If everything is correct, you can attempt the payment again through your account on our website.</li>
                                                            <li><strong>Contact Us:</strong> If you continue to experience issues, please do not hesitate to contact our customer support team for assistance.</li>
                                                        </ol>
                                                    </td>
                                                </tr>
                                            </table>

                                            <hr class="mb16" style="margin-bottom: 16px;">

                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Your satisfaction is our priority, and we are here to help you resolve this matter as quickly as possible.</p>

                                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                                                <tbody>
                                                <tr>
                                                    <td align="center">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                                            <tbody>
                                                            <tr>
                                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center"><a href="https://postdrop.io" target="_blank" style="border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact us</a></td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>

                                            <p class="align-center" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">Thank you for your attention to this issue!</p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                ',
                'depth' => $templatePayment->depth + 1,
                'parent_id' => $templatePayment->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
            [
                'name' => 'Your Payment Has Been Refunded',
                'active' => true,
                'smtp_account_id' => $smtpAccount->id,
                'email_subject' => 'Your Payment Has Been Refunded',
                'email_bcc' => 'bcc@example.com',
                'order_statuses' => [],
                'html_main_section' => '<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
                        <tr>
                            <td>
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                                    <tr>
                                        <td>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Dear <strong>{{first_name}} {{last_name}}</strong>,</p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">We are writing to inform you that your payment of <strong>{{payment_amount}}</strong> for Order <strong>{{readable_id}}</strong> has been successfully refunded.
                                            </p>
                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">The refund has been processed to your original payment method and should appear in your account within <strong>[number of days] business days</strong>, depending on your bank or payment provider.
                                            </p>

                                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                We apologize for any inconvenience this may have caused and appreciate your understanding.
                                            </p>
                                            <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                For any questions or assistance, our customer support team is available for you:
                                            </p>

                                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                                                <tbody>
                                                <tr>
                                                    <td align="center">
                                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                                            <tbody>
                                                            <tr>
                                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center">
                                                                    <a href="https://postdrop.io" target="_blank" style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact Us
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                <div>
                                    <table class="apologize" role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%; display: flex; justify-content: center; align-items: center;" width="100%">
                                        <tr>
                                            <td class="align-center" style="text-align: center;" align="center">
                                                <p class="apologize-text" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; max-width: 18rem;">Thank you for choosing {{company_name}}. We hope to serve you again in the future.</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </table>',
                'depth' => $templatePayment->depth + 1,
                'parent_id' => $templatePayment->id,
                'html_heading' => '<div class="header" style="padding: 24px 0;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                        style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <img width="200" style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; padding-bottom: 16px;" src="{{logo}}" alt="Logo">
                                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{title}}</p>
                            </td>
                        </tr>
                    </table>
                </div>',
                'html_bottom_section' => '<div class="footer" style="padding: 24px 0; text-align: center; width: 100%;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                            <tr>
                                <td style="color: #9a9ea6; font-size: 12px; text-align: center;" align="center">
                                    <span class="apple-link" style="color: #9a9ea6; font-size: 12px; text-align: center;">Company Inc, 3 Abbey Road, San Francisco CA 94102</span>
                                    <br> Do not like these emails? <a href="https://postdrop.io" style="color: #9a9ea6; font-size: 12px; text-align: center;">Unsubscribe</a>.
                                </td>
                            </tr>
                            <tr>
                            </tr>
                        </table>
                    </div>',
            ],
        ];

        $createdTemplates = [];
        $sortIndex = max($templateBasic->sort_index, $templateMinimal->sort_index, $templatePayment->sort_index) + 1;

        foreach ($templates as $templateData) {
            $parentId = $templateData['parent_id'];

            if ($parentId == $templateBasic->id) {
                $parent = $templateBasic;
            } elseif ($parentId == $templateMinimal->id) {
                $parent = $templateMinimal;
            } elseif ($parentId == $templatePayment->id) {
                $parent = $templatePayment;
            } else {
                $parent = null;
            }

            $template = EmailTemplate::create([
                'name' => $templateData['name'],
                'active' => $templateData['active'],
                'smtp_account_id' => $templateData['smtp_account_id'],
                'email_subject' => $templateData['email_subject'],
                'email_bcc' => $templateData['email_bcc'],
                'html_heading' => $templateData['html_heading'],
                'html_main_section' => $templateData['html_main_section'],
                'html_bottom_section' => $templateData['html_bottom_section'],
                'depth' => $parent->depth + 1,
                'parent_id' => $parent->id,
            ]);

            $template->update(['sort_index' => $sortIndex++]);

            $template->orderStatuses()->attach($templateData['order_statuses']);

            $createdTemplates[] = $template;
        }
    }
}
