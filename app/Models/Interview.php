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
        'round_number',
        'round_name',
        'result',
        'evaluation_notes',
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
        'round_number' => 'integer',
        'interview_date' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public static function defaultRoundName(int $round): string
    {
        return match ($round) {
            1 => 'Vòng 1: Phỏng vấn Nhân sự (HR)',
            2 => 'Vòng 2: Phỏng vấn Chuyên môn / Kỹ thuật',
            3 => 'Vòng 3: Phỏng vấn Ban Giám đốc (Offer)',
            default => "Vòng {$round}: Phỏng vấn chuyên sâu",
        };
    }

    public static function roundPresets(): array
    {
        return [
            1 => 'Vòng 1: Phỏng vấn Nhân sự (HR)',
            2 => 'Vòng 2: Phỏng vấn Chuyên môn / Kỹ thuật',
            3 => 'Vòng 3: Phỏng vấn Ban Giám đốc (Offer)',
            4 => 'Vòng 4: Phỏng vấn bổ sung',
        ];
    }

    public function application()
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }
}
