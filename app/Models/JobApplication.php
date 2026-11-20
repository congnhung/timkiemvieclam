<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $table = 'job_applications';

    protected $with = ['interview'];

    protected $fillable = [
        'job_id',
        'user_id',
        'employer_id',
        'applied_date',
        'cv_path',
        'resume_id',
        'cv_type',
        'cover_letter',
        'status',
        'viewed_at',
        'ai_match_score',
        'ai_match_data',
    ];

    protected $casts = [
        'ai_match_data' => 'array',
        'applied_date' => 'datetime',
        'viewed_at' => 'datetime',
    ];

    public function interview()
    {
        return $this->hasOne(Interview::class, 'job_application_id');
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

    public function job() {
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
}
