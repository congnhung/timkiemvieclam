<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    use HasFactory;

    protected $table = 'job_offers';

    protected $fillable = [
        'job_application_id',
        'start_date',
        'salary',
        'probation',
        'location',
        'contact',
        'notes',
        'candidate_response',
        'candidate_response_note',
        'responded_at',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }
}
