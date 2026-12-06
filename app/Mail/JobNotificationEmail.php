<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobNotificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public array $mailData;

    public function __construct(array $mailData)
    {
        $this->mailData = $mailData;
    }

    public function envelope(): Envelope
    {
        $eventType = (string) ($this->mailData['event_type'] ?? 'applied');
        $jobTitle = strip_tags((string) ($this->mailData['job']->title ?? ($this->mailData['job_title'] ?? 'Vị trí tuyển dụng')));
        $candidateName = (string) ($this->mailData['user']->fullname ?? ($this->mailData['candidate_name'] ?? 'Ứng viên'));
        $roundName = (string) ($this->mailData['round_name'] ?? 'Phỏng vấn');

        $subject = match ($eventType) {
            'interview_confirmed' => "[TopWork] {$candidateName} xác nhận tham gia {$roundName} — {$jobTitle}",
            'interview_reschedule' => "[TopWork] {$candidateName} đề xuất đổi lịch {$roundName} — {$jobTitle}",
            'offer_accepted' => "[TopWork] {$candidateName} xác nhận nhận việc — {$jobTitle}",
            'offer_declined' => "[TopWork] {$candidateName} phản hồi từ chối Offer — {$jobTitle}",
            default => "[TopWork] Hồ sơ ứng tuyển mới: {$candidateName} — {$jobTitle}",
        };

        $fromAddress = config('mail.from.address') ?: 'no-reply@topwork.vn';
        $fromName = config('mail.from.name') ?: 'TopWork Tuyển Dụng';

        $replyTo = [];
        $candidateEmail = trim((string) ($this->mailData['user']->email ?? ($this->mailData['candidate_email'] ?? '')));
        if ($candidateEmail !== '' && filter_var($candidateEmail, FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new Address($candidateEmail, $candidateName);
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
            view: 'front.email.job-notification-email',
            with: ['mailData' => $this->mailData],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
