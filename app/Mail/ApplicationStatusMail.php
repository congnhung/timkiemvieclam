<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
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
        $status = (string) ($this->mailData['status'] ?? '2');
        $jobTitle = $this->mailData['job_title'] ?? 'Vị trí tuyển dụng';
        $companyName = $this->mailData['company_name'] ?? 'Doanh nghiệp';

        $subject = $status === '3'
            ? "[TopWork] Chúc mừng bạn đã TRÚNG TUYỂN vị trí {$jobTitle} tại {$companyName}"
            : "[TopWork] Thư mời phỏng vấn vị trí {$jobTitle} — {$companyName}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.application-status',
            with: ['mailData' => $this->mailData],
        );
    }
}
