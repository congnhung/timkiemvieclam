<?php

namespace App\Console\Commands;

use App\Events\RealtimeNotification;
use App\Mail\JobNotificationEmail;
use App\Models\EmailLog;
use App\Models\JobApplication;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendApplicationNotification extends Command
{
    protected $signature = 'app:send-application-notification {applicationId}';

    protected $description = 'Gửi thông báo Realtime và Email cho Nhà tuyển dụng sau khi ứng viên nộp hồ sơ (chạy nền không chặn phản hồi HTTP)';

    public function handle(): int
    {
        $applicationId = (int) $this->argument('applicationId');
        if ($applicationId <= 0) {
            return self::INVALID;
        }

        $application = JobApplication::with(['job', 'user', 'employer'])->find($applicationId);
        if (!$application || !$application->job || !$application->user) {
            return self::SUCCESS;
        }

        $job = $application->job;
        $user = $application->user;
        $employer = $application->employer;
        $employerId = (int) $application->employer_id;

        RealtimeNotification::push(
            $employerId,
            'Hồ sơ ứng tuyển mới',
            ($user->fullname ?: 'Ứng viên') . ' vừa ứng tuyển vị trí: ' . ($job->title ?? 'Tin tuyển dụng'),
            route('employer.candidates'),
            'success'
        );

        if ($employer && !empty($employer->email)) {
            $mailData = [
                'event_type' => 'applied',
                'employer' => $employer,
                'user' => $user,
                'job' => $job,
                'ai_match_score' => $application->ai_match_score,
                'cv_type' => $application->cv_type,
                'cover_letter' => $application->cover_letter,
                'action_url' => route('JobDetail_employer', $job->id),
            ];
            $empMailable = new JobNotificationEmail($mailData);
            $empSubject = $empMailable->envelope()->subject;

            try {
                Mail::to($employer->email)->send($empMailable);
                EmailLog::create([
                    'job_application_id' => $application->id,
                    'interview_id' => null,
                    'sender_id' => $user->id,
                    'recipient_id' => $employer->id,
                    'recipient_email' => $employer->email,
                    'event_type' => 'applied',
                    'round_number' => null,
                    'subject' => $empSubject,
                    'body_summary' => ($user->fullname ?: 'Ứng viên') . ' đã nộp hồ sơ ứng tuyển vào vị trí: ' . strip_tags($job->title),
                    'status' => 'sent',
                    'error_message' => null,
                    'sent_at' => now(),
                ]);
            } catch (\Throwable $e) {
                Log::warning('Không gửi được email báo NTD khi ứng viên nộp CV: ' . $e->getMessage());
                try {
                    EmailLog::create([
                        'job_application_id' => $application->id,
                        'interview_id' => null,
                        'sender_id' => $user->id,
                        'recipient_id' => $employer->id,
                        'recipient_email' => $employer->email,
                        'event_type' => 'applied',
                        'round_number' => null,
                        'subject' => $empSubject,
                        'body_summary' => ($user->fullname ?: 'Ứng viên') . ' đã nộp hồ sơ ứng tuyển vào vị trí: ' . strip_tags($job->title),
                        'status' => 'failed',
                        'error_message' => mb_substr($e->getMessage(), 0, 1000),
                        'sent_at' => null,
                    ]);
                } catch (\Throwable $logEx) {}
            }
        }

        return self::SUCCESS;
    }
}
