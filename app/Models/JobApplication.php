<?php

namespace App\Models;

use App\Models\Concerns\UnescapedJson;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory, UnescapedJson;

    protected $table = 'job_applications';

    protected $with = ['interview', 'interviews', 'offer'];

    protected $fillable = [
        'job_id',
        'user_id',
        'employer_id',
        'applied_date',
        'cv_path',
        'resume_id',
        'cv_type',
        'cover_letter',
        'hr_note',
        'quick_apply_data',
        'status',
        'viewed_at',
        'ai_match_score',
        'ai_match_data',
    ];

    protected $casts = [
        'quick_apply_data' => 'array',
        'ai_match_data' => 'array',
        'applied_date' => 'datetime',
        'viewed_at' => 'datetime',
    ];

    /**
     * Vòng phỏng vấn hiện tại (mới nhất theo số thứ tự vòng)
     */
    public function interview()
    {
        return $this->hasOne(Interview::class, 'job_application_id')->ofMany('round_number', 'max');
    }

    /**
     * Tất cả các vòng phỏng vấn (Vòng 1, Vòng 2, Vòng 3...)
     */
    public function interviews()
    {
        return $this->hasMany(Interview::class, 'job_application_id')->orderBy('round_number', 'asc');
    }

    /**
     * Thư mời nhận việc chính thức (Offer Letter - quan hệ 1-1 chuẩn 3NF)
     */
    public function offer()
    {
        return $this->hasOne(JobOffer::class, 'job_application_id');
    }

    public function getCurrentRoundNumberAttribute(): int
    {
        return (int) ($this->interview?->round_number ?? 1);
    }

    public function getCurrentRoundNameAttribute(): string
    {
        return (string) ($this->interview?->round_name ?: Interview::defaultRoundName($this->current_round_number));
    }

    public function getCurrentRoundResultAttribute(): string
    {
        return (string) ($this->interview?->result ?? 'pending');
    }

    public function getNextRoundNumberAttribute(): int
    {
        return $this->interview ? ((int) $this->interview->round_number + 1) : 1;
    }

    public function getInterviewDateAttribute()
    {
        return $this->interview?->interview_date;
    }

    public function getInterviewTypeAttribute()
    {
        return $this->interview?->interview_type;
    }

    public function getInterviewLocationAttribute()
    {
        return $this->interview?->interview_location;
    }

    public function getInterviewContactAttribute()
    {
        return $this->interview?->interview_contact;
    }

    public function getInterviewNotesAttribute()
    {
        return $this->interview?->interview_notes;
    }

    public function getCandidateResponseAttribute()
    {
        return $this->interview?->candidate_response ?? 'pending';
    }

    public function getCandidateResponseNoteAttribute()
    {
        return $this->interview?->candidate_response_note;
    }

    public function getRespondedAtAttribute()
    {
        return $this->interview?->responded_at;
    }

    // Accessors cho Thư mời nhận việc (đọc từ bảng `job_offers`)
    public function getOfferStartDateAttribute()
    {
        return $this->offer?->start_date;
    }

    public function getOfferSalaryAttribute()
    {
        return $this->offer?->salary;
    }

    public function getOfferProbationAttribute()
    {
        return $this->offer?->probation;
    }

    public function getOfferLocationAttribute()
    {
        return $this->offer?->location;
    }

    public function getOfferContactAttribute()
    {
        return $this->offer?->contact;
    }

    public function getOfferNotesAttribute()
    {
        return $this->offer?->notes;
    }

    public function getOfferResponseAttribute()
    {
        return $this->offer?->candidate_response;
    }

    public function getOfferResponseNoteAttribute()
    {
        return $this->offer?->candidate_response_note;
    }

    public function getOfferRespondedAtAttribute()
    {
        return $this->offer?->responded_at;
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function resume()
    {
        return $this->belongsTo(Resume::class, 'resume_id');
    }

    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class, 'job_application_id')->orderBy('created_at', 'desc');
    }

    public function latestEmailLog()
    {
        return $this->hasOne(EmailLog::class, 'job_application_id')->latestOfMany();
    }
}
