<?php

namespace Database\Seeders;

use App\Models\EmailPlaceholder;
use App\Models\EmailTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmailPlaceholderSeeder extends Seeder
{
    public function run(): void
    {
        $cancelledTemplates = EmailTemplate::whereIn('name', [
            'Your Order Has Been Canceled',
            'Some problems with payment for your order',
            'Some problems with your payment'
        ])->pluck('id');

        $issueTemplateId = EmailTemplate::where('email_subject', 'Issues with Fulfilling Your Order')->value('id');
        $paidTemplateId = EmailTemplate::where('email_subject', 'Your order paid successfully')->value('id');
        $placedTemplateId = EmailTemplate::where('email_subject', 'Your order placed successfully')->value('id');
        $processedTemplateId = EmailTemplate::where('email_subject', 'Your Order Has Been Processed!')->value('id');
        $statusTemplateId = EmailTemplate::where('email_subject', 'Your order status has been changed!')->value('id');
        $issuePaymentTemplateId = EmailTemplate::where('email_subject', 'Your Payment Has Some Issue')->value('id');
        $refundPaymentTemplateId = EmailTemplate::where('email_subject', 'Your Payment Has Been Refunded')->value('id');
        $inviteTemplateId = EmailTemplate::where('email_subject', 'Invitation To Join A Team')->value('id');
        $inviteAdminTemplateId = EmailTemplate::where('email_subject', 'Inviting A New Admin')->value('id');
        $inviteSellerTemplateId = EmailTemplate::where('email_subject', 'Inviting A New Seller')->value('id');
        $autoProcessedTemplateId = EmailTemplate::where('email_subject', 'Your Order Has Been Auto Processed!')->value('id');

        $allPlaceholders = [
            // issueTemplate
            ['email_template_id' => $issueTemplateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => "{{first_name}}"],
            ['email_template_id' => $issueTemplateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => "{{last_name}}"],
            ['email_template_id' => $issueTemplateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => "{{readable_id}}"],
            ['email_template_id' => $issueTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],
            ['email_template_id' => $issueTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],

            // paidTemplate
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => "{{first_name}}"],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => "{{last_name}}"],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => "{{readable_id}}"],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Subtotal', 'placeholder_code' => "{{subtotal}}"],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Tax Amount', 'placeholder_code' => "{{tax_amount}}"],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Delivery Amount', 'placeholder_code' => "{{delivery_amount}}"],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Total', 'placeholder_code' => "{{total}}"],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Discount', 'placeholder_code' => '{{discountAmount}}'],
            ['email_template_id' => $paidTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],

            // placedTemplate
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => "{{first_name}}"],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => "{{last_name}}"],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => "{{readable_id}}"],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Subtotal', 'placeholder_code' => "{{subtotal}}"],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Tax Amount', 'placeholder_code' => "{{tax_amount}}"],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Delivery Amount', 'placeholder_code' => "{{delivery_amount}}"],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Total', 'placeholder_code' => "{{total}}"],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Discount', 'placeholder_code' => '{{discountAmount}}'],
            ['email_template_id' => $placedTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],

            // processedTemplate
            ['email_template_id' => $processedTemplateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => "{{first_name}}"],
            ['email_template_id' => $processedTemplateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => "{{last_name}}"],
            ['email_template_id' => $processedTemplateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => "{{readable_id}}"],
            ['email_template_id' => $processedTemplateId, 'placeholder_name' => 'Total', 'placeholder_code' => "{{total}}"],
            ['email_template_id' => $processedTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $processedTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],


            // statusTemplate
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => "{{first_name}}"],
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => "{{last_name}}"],
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => "{{readable_id}}"],
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Status', 'placeholder_code' => "{{status}}"],
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Store Email', 'placeholder_code' => "{{admin_email}}"],
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Store Contact Number', 'placeholder_code' => "{{contact_number}}"],
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Tracking Link', 'placeholder_code' => '{{tracking_link}}'],
            ['email_template_id' => $statusTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],

            // issuePaymentTemplate
            ['email_template_id' => $issuePaymentTemplateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => "{{first_name}}"],
            ['email_template_id' => $issuePaymentTemplateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => "{{last_name}}"],
            ['email_template_id' => $issuePaymentTemplateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => "{{readable_id}}"],
            ['email_template_id' => $issuePaymentTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $issuePaymentTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],

            // refundPaymentTemplate
            ['email_template_id' => $refundPaymentTemplateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => "{{first_name}}"],
            ['email_template_id' => $refundPaymentTemplateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => "{{last_name}}"],
            ['email_template_id' => $refundPaymentTemplateId, 'placeholder_name' => 'Payment Amount', 'placeholder_code' => "{{payment_amount}}"],
            ['email_template_id' => $refundPaymentTemplateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => "{{readable_id}}"],
            ['email_template_id' => $refundPaymentTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $refundPaymentTemplateId, 'placeholder_name' => 'Company Name', 'placeholder_code' => '{{company_name}}'],
            ['email_template_id' => $refundPaymentTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],

            // inviteSellerTemplate
            ['email_template_id' => $inviteTemplateId, 'placeholder_name' => 'Seller Name', 'placeholder_code' => "{{sellerName}}"],
            ['email_template_id' => $inviteTemplateId, 'placeholder_name' => 'Team Name', 'placeholder_code' => "{{teamName}}"],
            ['email_template_id' => $inviteTemplateId, 'placeholder_name' => 'Set Link', 'placeholder_code' => "{{setPassLink}}"],
            ['email_template_id' => $inviteTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $inviteTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],

            // inviteAdminTemplate
            ['email_template_id' => $inviteAdminTemplateId, 'placeholder_name' => 'Admin Name', 'placeholder_code' => "{{adminName}}"],
            ['email_template_id' => $inviteAdminTemplateId, 'placeholder_name' => 'Set Link', 'placeholder_code' => "{{setPassLink}}"],
            ['email_template_id' => $inviteAdminTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $inviteAdminTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],

            // inviteSellerTemplate
            ['email_template_id' => $inviteSellerTemplateId, 'placeholder_name' => 'Seller Name', 'placeholder_code' => "{{sellerName}}"],
            ['email_template_id' => $inviteSellerTemplateId, 'placeholder_name' => 'Set Link', 'placeholder_code' => "{{setPassLink}}"],
            ['email_template_id' => $inviteSellerTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $inviteSellerTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],

            // autoProcessedTemplate
            ['email_template_id' => $autoProcessedTemplateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => "{{first_name}}"],
            ['email_template_id' => $autoProcessedTemplateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => "{{last_name}}"],
            ['email_template_id' => $autoProcessedTemplateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => "{{readable_id}}"],
            ['email_template_id' => $autoProcessedTemplateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
            ['email_template_id' => $autoProcessedTemplateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],
        ];

        foreach ($cancelledTemplates as $templateId) {
            $allPlaceholders = array_merge($allPlaceholders, [
                ['email_template_id' => $templateId, 'placeholder_name' => 'Customer First Name', 'placeholder_code' => '{{first_name}}'],
                ['email_template_id' => $templateId, 'placeholder_name' => 'Customer Last Name', 'placeholder_code' => '{{last_name}}'],
                ['email_template_id' => $templateId, 'placeholder_name' => 'Order ID', 'placeholder_code' => '{{readable_id}}'],
                ['email_template_id' => $templateId, 'placeholder_name' => 'Total', 'placeholder_code' => '{{total}}'],
                ['email_template_id' => $templateId, 'placeholder_name' => 'Brand Logo', 'placeholder_code' => '{{logo}}'],
                ['email_template_id' => $templateId, 'placeholder_name' => 'Title', 'placeholder_code' => '{{title}}'],
            ]);
        }

        EmailPlaceholder::insert($allPlaceholders);
    }
}
