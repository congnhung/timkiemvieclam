<?php

namespace App\Models;

use App\Models\Concerns\UnescapedJson;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvReview extends Model
{
    use HasFactory, UnescapedJson;

    protected $table = 'cv_reviews';

    protected $fillable = [
        'resume_id',
        'user_id',
        'overall_score',
        'criteria_json',
        'strengths_json',
        'improvements_json',
        'rewritten_objective',
        'ai_source',
    ];

    protected $casts = [
        'overall_score' => 'integer',
        'criteria_json' => 'array',
        'strengths_json' => 'array',
        'improvements_json' => 'array',
    ];

    public function resume()
    {
        return $this->belongsTo(Resume::class, 'resume_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
