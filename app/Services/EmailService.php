<?php

namespace App\Services;

use App\Jobs\ProcessEmailJob;
use Illuminate\Support\Facades\View;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Models\SmtpAccount;

class EmailService
{
    protected PHPMailer $mailer;
    protected SMTPAccount $smtpAccount;

    public function __construct(SmtpAccount $smtpAccount)
    {
        $this->smtpAccount = $smtpAccount;
        $this->mailer = new PHPMailer(true);

        $this->mailer->isSMTP();
        $this->mailer->Host = $smtpAccount->host;
        $this->mailer->Port = $smtpAccount->port;
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $smtpAccount->username;
        $this->mailer->Password = $smtpAccount->password; // Decrypted password
        $this->mailer->SMTPSecure = $smtpAccount->encryption;
        $this->mailer->setFrom($smtpAccount->email_address, $smtpAccount->sender_name);
    }

    public function sendEmail(string $to, string $subject, string $body, ?string $invoicePath): true|string
    {
        try {
            $this->mailer->addAddress($to);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->isHTML(true);
            if ($invoicePath) {
                $this->mailer->addAttachment($invoicePath, "invoice.pdf");
            }

            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            throw new \RuntimeException("Failed to send email. Error: {$this->mailer->ErrorInfo}", 0, $e);
        }
    }

    public function dispatchEmail(string $to, string $subject, string $body, ?string $invoicePath): void
    {
        ProcessEmailJob::dispatch($this->smtpAccount, $to, $subject, $body, $invoicePath);
    }
}
