<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    use HasFactory;

    protected $table = 'interviews';

    protected $fillable = [
        'job_application_id',
        'interview_date',
        'interview_type',
        'interview_location',
        'interview_contact',
        'interview_notes',
        'candidate_response',
        'candidate_response_note',
        'responded_at',
    ];

    protected $casts = [
        'interview_date' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }
}
