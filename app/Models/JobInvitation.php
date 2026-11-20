<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobInvitation extends Model
{
    use HasFactory;

    protected $table = 'job_invitations';

    protected $fillable = [
        'employer_id',
        'candidate_id',
        'job_id',
        'resume_id',
        'conversation_id',
        'hr_note',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function job()
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    public function resume()
    {
        return $this->belongsTo(Resume::class, 'resume_id');
    }

    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }
}
