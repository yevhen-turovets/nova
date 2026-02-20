<?php

namespace App\Nova\Actions;

use App\Models\Refund;
use App\Models\Payment;
use App\Services\PaymentServiceFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class AddRefund extends Action
{
    use InteractsWithQueue, Queueable;

    public function handle(ActionFields $fields, $models)
    {
        foreach ($models as $payment) {
            if ($payment->status === 'refunded') {
                return Action::danger('This payment has already been fully refunded.');
            }

            $refundAmount = $fields->refund_amount;
            $refundReason = $fields->refund_reason;

            $paymentService = PaymentServiceFactory::create($payment->paymentProvider);
            try {
                $paymentService->processRefund($payment, $refundAmount, $refundReason);
                return Action::message('Refund processed successfully!');
            } catch (\Exception $e) {
                return Action::danger('Refund failed but record added successfully. Error: ' . $e->getMessage());
            }
        }
    }

    public function fields(NovaRequest $request)
    {
        return [
            Number::make('Refund Amount')->rules('nullable', 'numeric', 'min:0'),
            Textarea::make('Refund Reason', 'refund_reason')->rules('required', 'string'),
        ];
    }
}