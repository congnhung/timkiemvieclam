<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $mailData;

    public function __construct(array $mailData)
    {
        $this->mailData = $mailData;
    }

    public function envelope(): Envelope
    {
        $eventType = (string) ($this->mailData['event_type'] ?? '');
        $status = (string) ($this->mailData['status'] ?? '2');
        $jobTitle = $this->mailData['job_title'] ?? 'Vị trí tuyển dụng';
        $companyName = $this->mailData['company_name'] ?? 'Doanh nghiệp';
        $roundNumber = (int) ($this->mailData['round_number'] ?? 1);
        $passedRound = (int) ($this->mailData['passed_round_number'] ?? 0);

        if ($eventType === 'next_round' && $passedRound > 0) {
            $subject = "[TopWork] Mời phỏng vấn Vòng {$roundNumber} — {$jobTitle} ({$companyName})";
        } elseif ($eventType === 'hired' || $status === '3') {
            $subject = "[TopWork] Thư mời nhận việc — {$jobTitle} tại {$companyName}";
        } elseif ($eventType === 'rejected' || $status === '4') {
            $subject = "[TopWork] Kết quả ứng tuyển — {$jobTitle} tại {$companyName}";
        } else {
            $subject = "[TopWork] Thư mời phỏng vấn Vòng {$roundNumber} — {$jobTitle} ({$companyName})";
        }

        $fromAddress = config('mail.from.address') ?: 'no-reply@topwork.vn';
        $fromName = "{$companyName} (qua TopWork)";

        $replyTo = [];
        $employerEmail = trim((string) ($this->mailData['employer_email'] ?? ''));
        if ($employerEmail !== '' && filter_var($employerEmail, FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new Address($employerEmail, $companyName);
        }

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            replyTo: $replyTo,
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.application-status',
            with: ['mailData' => $this->mailData],
        );
    }
}
