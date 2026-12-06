<?php

namespace App\Models;

use App\Models\Concerns\UnescapedJson;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory, UnescapedJson;

    protected $table = 'resumes';

    protected $fillable = [
        'user_id',
        'title',
        'fullname',
        'candidate_title',
        'email',
        'phone',
        'birthday',
        'gender',
        'address',
        'website',
        'avatar',
        'theme_color',
        'template',
        'objective',
        'experience_data',
        'education_data',
        'skills_data',
        'projects_data',
        'certifications_data',
        'is_default',
    ];

    protected $casts = [
        'experience_data' => 'array',
        'education_data' => 'array',
        'skills_data' => 'array',
        'projects_data' => 'array',
        'certifications_data' => 'array',
        'is_default' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Chọn CV đầy đủ nhất của ứng viên (ưu tiên CV mặc định có dữ liệu chuyên môn, tránh chọn nhầm bản nháp trống)
     */
    public static function bestForUser(int $userId, bool $requireRich = false): ?self
    {
        $resumes = self::where('user_id', $userId)
            ->orderBy('is_default', 'DESC')
            ->orderBy('updated_at', 'DESC')
            ->get();

        if ($resumes->isEmpty()) {
            return null;
        }

        $best = null;
        $bestScore = -1;
        foreach ($resumes as $r) {
            $skillsCount = is_array($r->skills_data)
                ? count(array_filter($r->skills_data, fn($s) => trim(is_array($s) ? ($s['name'] ?? '') : (string) $s) !== ''))
                : 0;
            $expCount = is_array($r->experience_data) ? count($r->experience_data) : 0;
            $title = trim((string) ($r->candidate_title ?: ''));
            $hasSpecificTitle = $title !== '' && mb_strtolower($title, 'UTF-8') !== 'ứng viên tìm việc';
            $score = ($skillsCount * 3) + ($expCount * 2) + ($hasSpecificTitle ? 4 : 0) + ($r->is_default ? 1 : 0);

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $r;
            }
        }

        if ($requireRich && $bestScore < 3) {
            return null;
        }

        return $best;
    }

    /**
     * Tách dữ liệu mở rộng trong projects_data (tương thích ngược 100% với CV cũ, không cần thêm cột DB)
     */
    public function parsedSections(): array
    {
        $raw = is_array($this->projects_data) ? $this->projects_data : [];
        $projects = [];
        $activities = [];
        $languages = [];
        $references = [];
        $meta = [
            'lang' => 'vi',
            'font' => '',
            'hobby' => '',
            'show_qr' => true,
        ];

        foreach ($raw as $item) {
            if (is_string($item)) {
                if (trim($item) !== '') {
                    $activities[] = ['name' => trim($item), 'role' => '', 'period' => '', 'description' => ''];
                }
                continue;
            }
            if (!is_array($item)) {
                continue;
            }

            $type = $item['type'] ?? null;
            if ($type === '_meta') {
                $meta['lang'] = in_array($item['lang'] ?? 'vi', ['vi', 'en']) ? $item['lang'] : 'vi';
                $meta['font'] = $item['font'] ?? '';
                $meta['hobby'] = $item['hobby'] ?? '';
                $meta['show_qr'] = array_key_exists('show_qr', $item) ? (bool) $item['show_qr'] : true;
            } elseif ($type === 'project') {
                if (!empty($item['name']) || !empty($item['description'])) {
                    $projects[] = [
                        'name' => $item['name'] ?? '',
                        'role' => $item['role'] ?? '',
                        'period' => $item['period'] ?? '',
                        'description' => $item['description'] ?? '',
                    ];
                }
            } elseif ($type === 'activity') {
                if (!empty($item['name']) || !empty($item['description'])) {
                    $activities[] = [
                        'name' => $item['name'] ?? '',
                        'role' => $item['role'] ?? '',
                        'period' => $item['period'] ?? '',
                        'description' => $item['description'] ?? '',
                    ];
                }
            } elseif ($type === 'language') {
                if (!empty($item['name'])) {
                    $languages[] = [
                        'name' => $item['name'],
                        'level' => $item['level'] ?? '',
                    ];
                }
            } elseif ($type === 'reference') {
                if (!empty($item['name'])) {
                    $references[] = [
                        'name' => $item['name'],
                        'info' => $item['info'] ?? '',
                    ];
                }
            } else {
                // Dữ liệu cũ dạng ['name' => '...']
                if (!empty($item['name'])) {
                    $projects[] = [
                        'name' => $item['name'],
                        'role' => $item['role'] ?? '',
                        'period' => $item['period'] ?? '',
                        'description' => $item['description'] ?? '',
                    ];
                }
            }
        }

        return [
            'projects' => $projects,
            'activities' => $activities,
            'languages' => $languages,
            'references' => $references,
            'meta' => $meta,
        ];
    }
}

