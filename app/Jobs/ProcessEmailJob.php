<?php

namespace App\Jobs;

use App\Services\EmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\SmtpAccount;

class ProcessEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $to;
    protected string $subject;
    protected string $body;
    protected ?string $invoicePath;
    protected SmtpAccount $smtpAccount;

    public function __construct(SmtpAccount $smtpAccount, string $to, string $subject, string $body, ?string $invoicePath)
    {
        $this->to = $to;
        $this->subject = $subject;
        $this->body = $body;
        $this->smtpAccount = $smtpAccount;
        $this->invoicePath = $invoicePath;
    }

    public function handle(): void
    {
        $emailService = new EmailService($this->smtpAccount);
        $emailService->sendEmail($this->to, $this->subject, $this->body, $this->invoicePath);
    }

    public function failed(\Exception $exception): void
    {
        Log::error('SendEmailJob failed: ' . $exception->getMessage());
    }
}
