<?php

namespace App\Services;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobInvitation;
use App\Models\Resume;
use Illuminate\Support\Collection;

class TalentMatchService
{
    /**
     * Danh mục kỹ năng/từ khóa chuyên môn phổ biến để trích xuất tự động từ JD & CV
     */
    private const SKILL_DICTIONARY = [
        'PHP', 'Laravel', 'JavaScript', 'TypeScript', 'React', 'ReactJS', 'Vue', 'VueJS', 'Angular',
        'NodeJS', 'Express', 'Python', 'Django', 'Java', 'Spring Boot', 'C#', '.NET', 'Golang',
        'HTML', 'CSS', 'Bootstrap', 'Tailwind', 'SQL', 'MySQL', 'PostgreSQL', 'MongoDB', 'Redis',
        'Git', 'Docker', 'AWS', 'Linux', 'REST API', 'Flutter', 'React Native', 'Android', 'iOS',
        'QA', 'QC', 'Tester', 'Automation Test', 'DevOps', 'CI/CD', 'AI', 'Machine Learning',
        'Figma', 'Photoshop', 'Illustrator', 'UI/UX', 'Canva', 'Premiere', 'After Effects',
        'SEO', 'SEM', 'Google Ads', 'Facebook Ads', 'TikTok Ads', 'Content Marketing', 'Copywriting',
        'Digital Marketing', 'Social Media', 'PR', 'Branding', 'CRM',
        'Kế toán', 'Kế toán tổng hợp', 'MISA', 'Thuế', 'Báo cáo tài chính', 'Kiểm toán', 'Tài chính',
        'Excel', 'Word', 'PowerPoint', 'Power BI', 'Data Analysis', 'SAP', 'ERP',
        'Bán hàng', 'Sales', 'Kinh doanh', 'B2B', 'Telesales', 'Chăm sóc khách hàng', 'CSKH',
        'Nhân sự', 'Tuyển dụng', 'HR', 'C&B', 'Hành chính', 'Đào tạo',
        'Tiếng Anh', 'IELTS', 'TOEIC', 'Tiếng Nhật', 'Tiếng Trung', 'Tiếng Hàn',
        'Quản lý dự án', 'Agile', 'Scrum', 'AutoCAD', 'SolidWorks', 'Logistics', 'Xuất nhập khẩu',
    ];

    private const TITLE_STOPWORDS = [
        'tuyen', 'dung', 'nhan', 'vien', 'chuyen', 'vi', 'tri', 'lam', 'viec', 'tai', 'va', 'cho',
        'cac', 'cua', 'theo', 'gap', 'luong', 'cao', 'fulltime', 'parttime', 'thuc', 'tap', 'sinh',
        'cong', 'ty', 'tnhh', 'co', 'phan', 'ngay', 'moi', 'nam', 'nu',
    ];

    /**
     * Quét toàn bộ kho CV ứng viên cho 1 tin tuyển dụng cụ thể
     */
    public function analyzePoolForJob(Job $job, ?Collection $resumes = null, ?int $employerIdForInvite = null): array
    {
        if ($resumes === null) {
            $resumes = Resume::query()
                ->select('resumes.*')
                ->join('users', 'resumes.user_id', '=', 'users.id')
                ->where('users.role', 'user')
                ->where('users.status', 1)
                ->with('user')
                ->orderBy('resumes.is_default', 'DESC')
                ->orderBy('resumes.updated_at', 'DESC')
                ->get();
        }

        // Ứng viên đã nộp hồ sơ vào tin này
        $appliedUserIds = JobApplication::where('job_id', $job->id)
            ->pluck('user_id')
            ->map(fn($id) => (int) $id)
            ->flip()
            ->all();

        // Ứng viên đã được mời vào tin này
        $invQuery = JobInvitation::where('job_id', $job->id);
        if ($employerIdForInvite) {
            $invQuery->where('employer_id', $employerIdForInvite);
        }
        $invitedUserIds = $invQuery->pluck('candidate_id')
            ->map(fn($id) => (int) $id)
            ->flip()
            ->all();

        $jobSkills = $this->extractJobSkills($job);
        $scored = [];
        $highCount = 0;
        $mediumCount = 0;
        $lowCount = 0;
        $matchedScoreSum = 0;

        foreach ($resumes as $cv) {
            $res = $this->scoreResumeForJob($job, $cv, $jobSkills);
            $res['resume'] = $cv;
            $res['already_applied'] = isset($appliedUserIds[(int) $cv->user_id]);
            $res['already_invited'] = isset($invitedUserIds[(int) $cv->user_id]);

            if ($res['tier'] === 'high') {
                $highCount++;
                $matchedScoreSum += $res['score'];
            } elseif ($res['tier'] === 'medium') {
                $mediumCount++;
                $matchedScoreSum += $res['score'];
            } else {
                $lowCount++;
            }

            $scored[] = $res;
        }

        usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);

        $totalPool = count($scored);
        $matchedCount = $highCount + $mediumCount;
        $matchRate = $totalPool > 0 ? round(($matchedCount / $totalPool) * 100, 1) : 0.0;
        $avgMatchedScore = $matchedCount > 0 ? round($matchedScoreSum / $matchedCount) : 0;

        return [
            'job' => $job,
            'total_pool' => $totalPool,
            'matched_count' => $matchedCount,
            'high_count' => $highCount,
            'medium_count' => $mediumCount,
            'low_count' => $lowCount,
            'match_rate' => $matchRate,
            'avg_matched_score' => $avgMatchedScore,
            'job_skills' => $jobSkills,
            'candidates' => $scored,
        ];
    }

    /**
     * Tính nhanh số lượng CV phù hợp cho danh sách nhiều tin tuyển dụng (dùng cho bảng Tổng quan / Matrix)
     */
    public function summarizeJobsAgainstPool(Collection $jobs, ?Collection $resumes = null): array
    {
        if ($resumes === null) {
            $resumes = Resume::query()
                ->select('resumes.*')
                ->join('users', 'resumes.user_id', '=', 'users.id')
                ->where('users.role', 'user')
                ->where('users.status', 1)
                ->with('user')
                ->get();
        }

        $totalPool = $resumes->count();
        $map = [];

        foreach ($jobs as $job) {
            $jobSkills = $this->extractJobSkills($job);
            $matched = 0;
            $high = 0;
            $bestScore = 0;

            foreach ($resumes as $cv) {
                $r = $this->scoreResumeForJob($job, $cv, $jobSkills);
                if ($r['score'] > $bestScore) {
                    $bestScore = $r['score'];
                }
                if ($r['tier'] === 'high') {
                    $high++;
                    $matched++;
                } elseif ($r['tier'] === 'medium') {
                    $matched++;
                }
            }

            $map[$job->id] = [
                'total_pool' => $totalPool,
                'matched_count' => $matched,
                'high_count' => $high,
                'best_score' => $bestScore,
                'match_rate' => $totalPool > 0 ? round(($matched / $totalPool) * 100, 1) : 0.0,
            ];
        }

        return $map;
    }

    /**
     * Chấm điểm độ phù hợp (0-100%) giữa 1 tin tuyển dụng và 1 bản CV Online
     */
    public function scoreResumeForJob(Job $job, Resume $resume, ?array $preExtractedJobSkills = null): array
    {
        $jobSkills = $preExtractedJobSkills ?? $this->extractJobSkills($job);
        $resumeFullText = $this->buildResumePlainText($resume);
        $resumeAscii = $this->toAsciiLower($resumeFullText);
        $resumeSkills = $this->extractResumeSkillList($resume);

        // 1. Khớp chức danh & ngành nghề (tối đa 34 điểm)
        $jobTitleText = trim(($job->title ?? '') . ' ' . ($job->career->name ?? ''));
        $jobTokens = $this->tokenizeImportant($jobTitleText);

        $cvTitleText = trim(($resume->candidate_title ?? '') . ' ' . ($resume->title ?? ''));
        $cvTitleAscii = $this->toAsciiLower($cvTitleText);

        $titleHit = 0;
        $bodyHit = 0;
        foreach ($jobTokens as $tok) {
            if ($cvTitleAscii !== '' && str_contains($cvTitleAscii, $tok)) {
                $titleHit++;
            } elseif (str_contains($resumeAscii, $tok)) {
                $bodyHit++;
            }
        }
        $tokenCount = max(1, count($jobTokens));
        $titleRatio = min(1.0, ($titleHit * 1.0 + $bodyHit * 0.55) / $tokenCount);
        $titleScore = (int) round($titleRatio * 34);

        // 2. Khớp kỹ năng & từ khóa chuyên môn (tối đa 42 điểm)
        $matchedSkills = [];
        $missingSkills = [];
        if (!empty($jobSkills)) {
            foreach ($jobSkills as $sk) {
                $skAscii = $this->toAsciiLower($sk);
                if ($skAscii !== '' && str_contains($resumeAscii, $skAscii)) {
                    $matchedSkills[] = $sk;
                } else {
                    $missingSkills[] = $sk;
                }
            }
            $skillRatio = count($matchedSkills) / max(1, count($jobSkills));
            $skillScore = (int) round(min(1.0, $skillRatio * 1.15) * 42);
        } else {
            // Nếu JD không khai báo keywords rõ ràng, đối chiếu từ khóa mô tả công việc
            $descTokens = $this->tokenizeImportant(strip_tags(($job->qualifications ?? '') . ' ' . ($job->description ?? '')));
            $descTokens = array_slice($descTokens, 0, 14);
            $hits = 0;
            foreach ($descTokens as $t) {
                if (str_contains($resumeAscii, $t)) {
                    $hits++;
                }
            }
            $skillScore = !empty($descTokens)
                ? (int) round(min(1.0, ($hits / count($descTokens)) * 1.2) * 42)
                : 18;
        }

        // 3. Khớp địa điểm làm việc theo 34 tỉnh thành (tối đa 12 điểm)
        $jobProv = $this->cleanProvince($job->province ?? '');
        $cvProv = $this->cleanProvince(($resume->address ?? '') . ' ' . ($resume->user->province ?? ''));
        $locationMatch = false;
        if ($jobProv === '' || $cvProv === '') {
            $locationScore = 6;
        } elseif (str_contains($cvProv, $jobProv) || str_contains($jobProv, $cvProv)) {
            $locationScore = 12;
            $locationMatch = true;
        } else {
            $locationScore = 3;
        }

        // 4. Độ đầy đủ hồ sơ & mức độ sẵn sàng (tối đa 12 điểm)
        $completeness = 0;
        if (!empty($resume->objective)) $completeness += 3;
        if (is_array($resume->experience_data) && count($resume->experience_data) > 0) $completeness += 4;
        if (!empty($resumeSkills)) $completeness += 3;
        if (is_array($resume->education_data) && count($resume->education_data) > 0) $completeness += 2;

        $totalScore = min(99, max(8, $titleScore + $skillScore + $locationScore + $completeness));
        $tier = $totalScore >= 75 ? 'high' : ($totalScore >= 55 ? 'medium' : 'low');

        $reasons = [];
        if ($titleScore >= 22) {
            $reasons[] = 'Định hướng vị trí khớp cao với chức danh tuyển dụng';
        }
        if (count($matchedSkills) > 0) {
            $reasons[] = 'Khớp ' . count($matchedSkills) . '/' . max(1, count($jobSkills)) . ' kỹ năng chuyên môn';
        }
        if ($locationMatch) {
            $reasons[] = 'Cùng khu vực làm việc (' . ($job->province ?: 'Việt Nam') . ')';
        }
        if (is_array($resume->experience_data) && count($resume->experience_data) > 0) {
            $reasons[] = 'Có kinh nghiệm thực tế (' . count($resume->experience_data) . ' mục)';
        }

        return [
            'score' => $totalScore,
            'tier' => $tier,
            'title_score' => $titleScore,
            'skill_score' => $skillScore,
            'location_score' => $locationScore,
            'completeness_score' => $completeness,
            'matched_skills' => array_slice($matchedSkills, 0, 6),
            'missing_skills' => array_slice($missingSkills, 0, 5),
            'cv_skills' => array_slice($resumeSkills, 0, 6),
            'location_match' => $locationMatch,
            'reasons' => $reasons,
        ];
    }

    /**
     * Phân tích nhận định chuyên sâu bằng Google Gemini AI (có cơ chế dự phòng nội bộ 100% ổn định)
     */
    public function summarizePoolWithGemini(Job $job, array $analysis): array
    {
        $top = array_slice($analysis['candidates'] ?? [], 0, 5);
        $topLines = [];
        foreach ($top as $idx => $item) {
            $cv = $item['resume'];
            $name = $cv->fullname ?: ($cv->user->fullname ?? 'Ứng viên #' . $cv->id);
            $title = $cv->candidate_title ?: ($cv->title ?: 'Chưa ghi chức danh');
            $matched = !empty($item['matched_skills']) ? implode(', ', $item['matched_skills']) : 'Khớp theo mô tả';
            $missing = !empty($item['missing_skills']) ? implode(', ', $item['missing_skills']) : 'Không đáng kể';
            $topLines[] = ($idx + 1) . ". {$name} ({$title}) — Điểm khớp: {$item['score']}% | Kỹ năng khớp: {$matched} | Còn thiếu: {$missing}";
        }

        $prompt = "Bạn là chuyên gia phân tích tuyển dụng (ATS AI). Hãy viết một bản đánh giá ngắn gọn (tối đa 180 từ, trình bày bằng 3 gạch đầu dòng rõ ràng, tiếng Việt chuẩn học thuật, không dùng emoji thừa) cho vị trí:\n"
            . "- Vị trí: {$job->title}\n"
            . "- Địa điểm: " . ($job->province ?: 'Toàn quốc') . " | Mức lương: " . ($job->salary ?: 'Thỏa thuận') . "\n"
            . "- Kỹ năng yêu cầu: " . (!empty($analysis['job_skills']) ? implode(', ', $analysis['job_skills']) : 'Theo mô tả công việc') . "\n"
            . "- Kết quả quét toàn bộ kho CV hệ thống: Tổng {$analysis['total_pool']} CV, có {$analysis['matched_count']} CV phù hợp (>=55%, chiếm {$analysis['match_rate']}%), trong đó {$analysis['high_count']} CV rất phù hợp (>=75%).\n"
            . "- Top ứng viên khớp cao nhất:\n" . (empty($topLines) ? "Chưa có CV nào trong kho." : implode("\n", $topLines)) . "\n"
            . "Yêu cầu đầu ra: (1) Đánh giá nguồn cung kho CV cho vị trí này, (2) Đề xuất Top ứng viên nên ưu tiên mời ứng tuyển/phỏng vấn, (3) Gợi ý cải thiện để tăng tỉ lệ chốt ứng viên.";

        try {
            $gemini = app(GeminiService::class);
            if ($gemini->isConfigured()) {
                $reply = $gemini->generateText($prompt);
                if (!empty(trim((string) $reply))) {
                    return [
                        'source' => 'gemini',
                        'summary' => trim($reply),
                    ];
                }
            }
        } catch (\Throwable $e) {
        }

        // Cơ chế phân tích nội bộ dự phòng khi Gemini không khả dụng
        $supplyLevel = $analysis['matched_count'] >= 5
            ? 'dồi dào'
            : ($analysis['matched_count'] >= 2 ? 'ở mức trung bình' : 'đang khá khan hiếm');

        $topNames = [];
        foreach (array_slice($top, 0, 3) as $item) {
            if ($item['score'] >= 55) {
                $cv = $item['resume'];
                $name = $cv->fullname ?: ($cv->user->fullname ?? 'Ứng viên');
                $topNames[] = "{$name} ({$item['score']}%)";
            }
        }

        $recLine = !empty($topNames)
            ? '• Ưu tiên tiếp cận: Nên gửi lời mời ứng tuyển sớm tới ' . implode(', ', $topNames) . ' vì có độ khớp cao về kỹ năng và định hướng vị trí.'
            : '• Ưu tiên tiếp cận: Hiện chưa có CV vượt ngưỡng khớp cao; nên mở rộng khu vực tìm kiếm hoặc điều chỉnh yêu cầu kỹ năng linh hoạt hơn.';

        $skillsNote = !empty($analysis['job_skills'])
            ? 'các từ khóa trọng tâm (' . implode(', ', array_slice($analysis['job_skills'], 0, 4)) . ')'
            : 'mô tả vị trí rõ ràng hơn';

        $fallback = "• Đánh giá nguồn cung: Quét {$analysis['total_pool']} CV trong kho ghi nhận {$analysis['matched_count']} CV phù hợp ({$analysis['match_rate']}%), gồm {$analysis['high_count']} hồ sơ rất phù hợp (≥75%). Nguồn ứng viên hiện tại {$supplyLevel}.\n"
            . "{$recLine}\n"
            . "• Gợi ý tối ưu: Tập trung nhấn mạnh {$skillsNote} và quyền lợi nổi bật khi gửi lời mời chủ động để tăng tỉ lệ phản hồi từ ứng viên.";

        return [
            'source' => 'engine',
            'summary' => $fallback,
        ];
    }

    public function extractJobSkills(Job $job): array
    {
        $skills = [];
        $seen = [];

        // 1. Lấy trực tiếp từ cột keywords của tin tuyển dụng
        if (!empty($job->keywords)) {
            foreach (explode(',', (string) $job->keywords) as $kw) {
                $clean = trim($kw, " \t\n\r\0\x0B[]\"'");
                if (mb_strlen($clean) >= 2 && mb_strlen($clean) <= 35) {
                    $key = $this->toAsciiLower($clean);
                    if (!isset($seen[$key])) {
                        $seen[$key] = true;
                        $skills[] = $clean;
                    }
                }
            }
        }

        // 2. Quét từ điển kỹ năng trên tiêu đề + yêu cầu + mô tả
        $haystack = $this->toAsciiLower(
            ($job->title ?? '') . ' ' . strip_tags((string) ($job->qualifications ?? '')) . ' ' . strip_tags((string) ($job->description ?? ''))
        );

        foreach (self::SKILL_DICTIONARY as $dictSkill) {
            $needle = $this->toAsciiLower($dictSkill);
            if ($needle === '' || isset($seen[$needle])) {
                continue;
            }
            if (preg_match('/(?:^|[^a-z0-9])' . preg_quote($needle, '/') . '(?:$|[^a-z0-9])/i', $haystack)) {
                $seen[$needle] = true;
                $skills[] = $dictSkill;
            }
        }

        return array_slice($skills, 0, 12);
    }

    private function extractResumeSkillList(Resume $resume): array
    {
        $out = [];
        if (is_array($resume->skills_data)) {
            foreach ($resume->skills_data as $sk) {
                $name = is_array($sk) ? ($sk['name'] ?? '') : (is_string($sk) ? $sk : '');
                $name = trim($name);
                if ($name !== '') {
                    $out[] = $name;
                }
            }
        }
        return $out;
    }

    private function buildResumePlainText(Resume $resume): string
    {
        $parts = [
            $resume->title ?? '',
            $resume->candidate_title ?? '',
            $resume->objective ?? '',
            $resume->address ?? '',
            $resume->user->province ?? '',
        ];

        foreach (['skills_data', 'experience_data', 'education_data', 'projects_data', 'certifications_data'] as $field) {
            $val = $resume->{$field};
            if (is_array($val)) {
                array_walk_recursive($val, function ($v) use (&$parts) {
                    if (is_string($v) && trim($v) !== '') {
                        $parts[] = $v;
                    }
                });
            }
        }

        return implode(' ', $parts);
    }

    private function tokenizeImportant(string $text): array
    {
        $ascii = $this->toAsciiLower($text);
        $raw = preg_split('/[^a-z0-9\+\#]+/', $ascii) ?: [];
        $tokens = [];
        foreach ($raw as $w) {
            if (strlen($w) < 2 || in_array($w, self::TITLE_STOPWORDS, true)) {
                continue;
            }
            $tokens[$w] = true;
        }
        return array_keys($tokens);
    }

    private function cleanProvince(string $raw): string
    {
        $ascii = $this->toAsciiLower($raw);
        $ascii = preg_replace('/\b(thanh pho|tinh|tp\.?)\b/', '', $ascii);
        return trim(preg_replace('/\s+/', ' ', (string) $ascii));
    }

    private function toAsciiLower(string $str): string
    {
        $str = mb_strtolower($str, 'UTF-8');
        $map = [
            'à' => 'a', 'á' => 'a', 'ạ' => 'a', 'ả' => 'a', 'ã' => 'a', 'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ậ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a', 'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ặ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a',
            'è' => 'e', 'é' => 'e', 'ẹ' => 'e', 'ẻ' => 'e', 'ẽ' => 'e', 'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ệ' => 'e', 'ể' => 'e', 'ễ' => 'e',
            'ì' => 'i', 'í' => 'i', 'ị' => 'i', 'ỉ' => 'i', 'ĩ' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ọ' => 'o', 'ỏ' => 'o', 'õ' => 'o', 'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ộ' => 'o', 'ổ' => 'o', 'ỗ' => 'o', 'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ợ' => 'o', 'ở' => 'o', 'ỡ' => 'o',
            'ù' => 'u', 'ú' => 'u', 'ụ' => 'u', 'ủ' => 'u', 'ũ' => 'u', 'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ự' => 'u', 'ử' => 'u', 'ữ' => 'u',
            'ỳ' => 'y', 'ý' => 'y', 'ỵ' => 'y', 'ỷ' => 'y', 'ỹ' => 'y',
            'đ' => 'd',
        ];
        return strtr($str, $map);
    }
}
