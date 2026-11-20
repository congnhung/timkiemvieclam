<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MbtiQuestion extends Model
{
    use HasFactory;

    protected $table = 'mbti_questions';

    protected $fillable = [
        'axis',
        'question',
        'option_a_text',
        'option_a_value',
        'option_b_text',
        'option_b_value',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Tên đầy đủ của trục MBTI
     */
    public function getAxisLabelAttribute(): string
    {
        return match ($this->axis) {
            'EI' => 'E - I (Hướng ngoại / Hướng nội)',
            'SN' => 'S - N (Thực tế / Trực giác)',
            'TF' => 'T - F (Lý trí / Cảm xúc)',
            'JP' => 'J - P (Nguyên tắc / Linh hoạt)',
            default => $this->axis,
        };
    }
}
