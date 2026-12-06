<?php

namespace App\Models;

use App\Models\Concerns\UnescapedJson;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MbtiResult extends Model
{
    use HasFactory, UnescapedJson;

    protected $table = 'mbti_results';

    protected $fillable = [
        'user_id',
        'mbti_type',
        'personality_name',
        'scores_json',
        'recommended_careers',
    ];

    protected $casts = [
        'scores_json' => 'array',
        'recommended_careers' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
