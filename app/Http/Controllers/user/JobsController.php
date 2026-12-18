<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Careers;
use App\Models\JobType;
use App\Models\Job;
use App\Models\SavedJob;
use App\Models\User;
use App\Models\NotificationUser;
use App\Models\NotificationEmployer;
use App\Models\JobApplication;
use App\Models\Resume;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class JobsController extends Controller
{

  public function index(Request $request)
  {
    $provincesList = config('vietnam_provinces_34.provinces', []);
    $careers = Careers::where('status', 1)->orderBy('name', 'ASC')->get();
    $jobTypes = JobType::where('status', 1)->orderBy('name', 'ASC')->get();

    $jobs = Job::where('status', 1);

    // Tìm kiếm theo từ khóa: ưu tiên khớp chính xác Tiêu đề, Kỹ năng/Keywords, Tên công ty & Ngành nghề
    if (!empty($request->keyword)) {
      $keyword = trim($request->keyword);
      $strictMatches = (clone $jobs)->where(function ($query) use ($keyword) {
        $query->where('title', 'like', '%' . $keyword . '%')
          ->orWhere('keywords', 'like', '%' . $keyword . '%')
          ->orWhere('company_name', 'like', '%' . $keyword . '%')
          ->orWhereHas('career', function ($cq) use ($keyword) {
            $cq->where('name', 'like', '%' . $keyword . '%');
          });
      })->count();

      if ($strictMatches > 0) {
        $jobs = $jobs->where(function ($query) use ($keyword) {
          $query->where('title', 'like', '%' . $keyword . '%')
            ->orWhere('keywords', 'like', '%' . $keyword . '%')
            ->orWhere('company_name', 'like', '%' . $keyword . '%')
            ->orWhereHas('career', function ($cq) use ($keyword) {
              $cq->where('name', 'like', '%' . $keyword . '%');
            });
        });
      } else {
        // Chỉ mở rộng tìm trong mô tả công việc nếu các cột chính không có kết quả
        $jobs = $jobs->where('description', 'like', '%' . $keyword . '%');
      }
    }

    // Lọc theo Tỉnh / Thành phố (Hỗ trợ 34 tỉnh thành mới & tự động map các tỉnh cũ đã sáp nhập)
    if (!empty($request->province)) {
      $provinceInput = trim($request->province);

      $searchKeywords = [$provinceInput];
      foreach ($provincesList as $p) {
        if (
          $p['name'] == $provinceInput ||
          $p['full_name'] == $provinceInput ||
          $p['id'] == $provinceInput ||
          str_contains($provinceInput, $p['name']) ||
          (!empty($p['merged_from']) && in_array($provinceInput, $p['merged_from']))
        ) {
          $searchKeywords[] = $p['name'];
          $searchKeywords[] = $p['full_name'];
          if (!empty($p['merged_from'])) {
            $searchKeywords = array_merge($searchKeywords, $p['merged_from']);
          }
          break;
        }
      }
      $searchKeywords = array_unique(array_filter($searchKeywords));

      $jobs = $jobs->where(function ($q) use ($searchKeywords) {
        foreach ($searchKeywords as $kw) {
          $q->orWhere('province', 'like', '%' . $kw . '%')
            ->orWhere('district', 'like', '%' . $kw . '%')
            ->orWhere('wards', 'like', '%' . $kw . '%')
            ->orWhere('location_detail', 'like', '%' . $kw . '%');
        }
      });
    }

    // Lọc theo Ngành nghề (hỗ trợ 1 ngành ?career=ID hoặc nhiều ngành ?careers=1,2,3 từ gợi ý MBTI)
    $career = $request->career ?? $request->category;
    $multiCareerIds = [];
    $multiCareerNames = [];
    $mbtiFilter = strtoupper(trim((string) $request->mbti));
    if (!empty($career)) {
      $jobs = $jobs->where('career_id', $career);
    } elseif ($request->filled('careers')) {
      $rawCareerIds = is_array($request->careers) ? $request->careers : explode(',', (string) $request->careers);
      $multiCareerIds = array_values(array_unique(array_filter(array_map('intval', $rawCareerIds))));
      if (!empty($multiCareerIds)) {
        $jobs = $jobs->whereIn('career_id', $multiCareerIds);
        $multiCareerNames = $careers->whereIn('id', $multiCareerIds)->pluck('name')->values()->all();
      }
    }

    // Lọc theo Hình thức làm việc (Job Type)
    $jobTypeInput = $request->jobType ?? $request->job_type;
    $jobTypeArray = [];
    if (!empty($jobTypeInput)) {
      $jobTypeArray = is_array($jobTypeInput) ? $jobTypeInput : explode(',', $jobTypeInput);
      $jobTypeArray = array_map('intval', array_filter($jobTypeArray));
      if (!empty($jobTypeArray)) {
        $jobs = $jobs->whereIn('job_type_id', $jobTypeArray);
      }
    }

    // Lọc theo Kinh nghiệm
    if (!empty($request->experience)) {
      $exp = $request->experience;
      if ($exp == 'none' || $exp == '0') {
        $jobs = $jobs->where(function ($q) {
          $q->whereNull('experience')
            ->orWhere('experience', '0')
            ->orWhere('experience', 'none')
            ->orWhere('experience', 'like', '%không%')
            ->orWhere('experience', 'like', '%chưa%');
        });
      } elseif ($exp == 'under_1') {
        $jobs = $jobs->where(function ($q) {
          $q->where('experience', 'under_1')
            ->orWhere('experience', '<', 1)
            ->orWhere('experience', 'like', '%dưới 1%')
            ->orWhere('experience', 'like', '%< 1%');
        });
      } elseif ($exp == '5_plus' || $exp == '10_plus') {
        $jobs = $jobs->where(function ($q) {
          $q->where('experience', '>=', 5)
            ->orWhere('experience', '5_plus')
            ->orWhere('experience', '10_plus')
            ->orWhere('experience', 'like', '%trên 5%')
            ->orWhere('experience', 'like', '%trên 10%');
        });
      } else {
        $jobs = $jobs->where(function ($q) use ($exp) {
          $q->where('experience', $exp)
            ->orWhere('experience', 'like', '%' . $exp . ' năm%');
        });
      }
    }

    // Lọc theo Mức lương chuẩn xác
    if (!empty($request->salary_range)) {
      $allJobSalaries = Job::where('status', 1)->pluck('salary', 'id');
      $matchedSalaryIds = [];
      foreach ($allJobSalaries as $jobId => $salaryText) {
        if ($this->matchSalaryRange($salaryText, $request->salary_range)) {
          $matchedSalaryIds[] = $jobId;
        }
      }
      $jobs = $jobs->whereIn('id', $matchedSalaryIds);
    }

    // Lọc theo Cấp bậc (Job Level)
    if (!empty($request->job_level)) {
      $lvl = trim($request->job_level);
      $jobs = $jobs->where(function ($q) use ($lvl) {
        $q->where('job_level', 'like', '%' . $lvl . '%');
        if (mb_stripos($lvl, 'thực tập') !== false) {
          $q->orWhere('job_level', 'like', '%intern%')
            ->orWhere('job_level', 'like', '%fresher%')
            ->orWhere('title', 'like', '%thực tập%')
            ->orWhere('title', 'like', '%intern%');
        } elseif (mb_stripos($lvl, 'nhân viên') !== false) {
          $q->orWhere('job_level', 'like', '%chuyên viên%')
            ->orWhere('job_level', 'like', '%staff%')
            ->orWhere('job_level', 'like', '%middle%')
            ->orWhere('job_level', 'like', '%senior%');
        } elseif (mb_stripos($lvl, 'trưởng nhóm') !== false) {
          $q->orWhere('job_level', 'like', '%leader%')
            ->orWhere('job_level', 'like', '%lead%')
            ->orWhere('job_level', 'like', '%trưởng nhóm%');
        } elseif (mb_stripos($lvl, 'trưởng phòng') !== false) {
          $q->orWhere('job_level', 'like', '%quản lý%')
            ->orWhere('job_level', 'like', '%manager%');
        } elseif (mb_stripos($lvl, 'giám đốc') !== false) {
          $q->orWhere('job_level', 'like', '%director%')
            ->orWhere('job_level', 'like', '%quản lý%');
        }
      });
    }

    // Lọc việc làm Tuyển gấp (Còn hạn nộp <= 7 ngày hoặc tin nổi bật gấp)
    if ($request->boolean('urgent')) {
      $jobs = $jobs->where(function ($q) {
        $q->whereBetween('expiration_date', [now()->startOfDay(), now()->addDays(7)->endOfDay()])
          ->orWhere('isFeatured', 1);
      });
    }

    // Lọc "Việc làm không cần CV" (Ứng tuyển nhanh bằng SĐT & kinh nghiệm ngắn gọn)
    $isNoCvMode = $request->boolean('no_cv');
    if ($isNoCvMode) {
      $jobs = $jobs->where('allow_no_cv', 1);
    }

    // Lọc "Việc làm dành riêng cho bạn" dựa trên CV Online đầy đủ nhất của ứng viên
    $isRecommendedMode = $request->boolean('recommended');
    $recommendedResume = null;
    if ($isRecommendedMode && Auth::check()) {
      $recommendedResume = Resume::bestForUser(Auth::id(), true);

      if ($recommendedResume) {
        $terms = [];
        $genericStopwords = ['ứng', 'viên', 'tìm', 'việc', 'nhân', 'chuyên', 'công', 'làm', 'tại', 'cho', 'các', 'của', 'với'];
        if (!empty($recommendedResume->candidate_title)) {
          foreach (preg_split('/[\s,\/\-]+/u', trim($recommendedResume->candidate_title)) as $word) {
            $w = trim($word);
            if (mb_strlen($w) >= 3 && !in_array(mb_strtolower($w, 'UTF-8'), $genericStopwords, true)) {
              $terms[] = $w;
            }
          }
        }
        $skillsArr = is_array($recommendedResume->skills_data) ? $recommendedResume->skills_data : [];
        foreach ($skillsArr as $s) {
          $sName = is_array($s) ? ($s['name'] ?? '') : (is_string($s) ? $s : '');
          if (mb_strlen(trim($sName)) >= 2) {
            $terms[] = trim($sName);
          }
        }
        $terms = array_slice(array_unique($terms), 0, 8);

        if (!empty($terms)) {
          $matchedIds = (clone $jobs)->where(function ($q) use ($terms) {
            foreach ($terms as $term) {
              $q->orWhere('title', 'like', '%' . $term . '%')
                ->orWhere('keywords', 'like', '%' . $term . '%')
                ->orWhere('qualifications', 'like', '%' . $term . '%');
            }
          })->pluck('id')->toArray();

          if (!empty($matchedIds)) {
            $jobs = $jobs->whereIn('id', $matchedIds);
          }
        }
      }
    }

    $jobs = $jobs->with(['jobType', 'career', 'user']);

    // Sắp xếp: luôn đẩy các tin đã hết hạn (expiration_date < hôm nay) xuống cuối danh sách
    $jobs = $jobs->orderByRaw("CASE WHEN expiration_date IS NOT NULL AND DATE(expiration_date) < CURDATE() THEN 1 ELSE 0 END ASC");
    if ($request->sort == '0' || $request->sort == 'oldest') {
      $jobs = $jobs->orderBy('created_at', 'ASC');
    } else {
      // Mặc định: Ưu tiên tin nổi bật (isFeatured) lên đầu, sau đó theo ngày đăng mới nhất
      $jobs = $jobs->orderBy('isFeatured', 'DESC')->orderBy('created_at', 'DESC');
    }

    $jobsCount = (clone $jobs)->count();
    $jobs = $jobs->paginate(10)->withQueryString();

    $savedJobIds = [];
    if (Auth::check()) {
      $savedJobIds = SavedJob::where('user_id', Auth::id())->pluck('job_id')->toArray();
    }

    return view('front.jobs', [
      'careers' => $careers,
      'jobTypes' => $jobTypes,
      'jobs' => $jobs,
      'jobsCount' => $jobsCount,
      'jobTypeArray' => $jobTypeArray,
      'savedJobIds' => $savedJobIds,
      'provinces' => $provincesList,
      'isRecommendedMode' => $isRecommendedMode,
      'isNoCvMode' => $isNoCvMode,
      'recommendedResume' => $recommendedResume,
      'multiCareerNames' => $multiCareerNames,
      'mbtiFilter' => $mbtiFilter,
    ]);
  }

  public function detail($id)
  {
    $job = Job::where([
      'id' => $id,
    ])->with(['jobType', 'career', 'user'])->first();

    if ($job == null) {
      return view('errors.404');
    }

    $count = 0;
    if (Auth::check()) {
      $count = SavedJob::where([
        'user_id' => Auth::user()->id,
        'job_id' => $id,
      ])->count();
    }

    $userHasApplied = false;
    $userResumes = collect();
    if (Auth::check()) {
      $userHasApplied = JobApplication::where([
        'user_id' => Auth::user()->id,
        'job_id' => $id
      ])->count();

      $userResumes = Resume::where('user_id', Auth::id())
        ->orderBy('updated_at', 'DESC')
        ->get();
    }

    $applications = JobApplication::where('job_id', $id)->with('user')->get();

    // Việc làm tương tự cùng ngành nghề
    $relatedJobs = Job::where('career_id', $job->career_id)
      ->where('id', '!=', $job->id)
      ->where('status', 1)
      ->with(['jobType', 'user'])
      ->orderBy('isFeatured', 'DESC')
      ->orderBy('created_at', 'DESC')
      ->take(4)
      ->get();

    // AI CV Match: chỉ đọc kết quả đã lưu/cache khi mở trang (không tự gọi API để mở trang tức thì);
    // ứng viên bấm nút "Phân tích bằng AI" sẽ gọi AJAX live qua analyzeAiMatch().
    $aiMatch = null;
    $hasCandidateResume = false;
    $candidateResumeTitle = null;
    if (Auth::check() && Auth::user()->role === 'user') {
      $candResume = Resume::bestForUser(Auth::id());
      if ($candResume) {
        $hasCandidateResume = true;
        $candidateResumeTitle = $candResume->title ?? 'CV trực tuyến';
      }

      $existingApp = JobApplication::where('job_id', $id)->where('user_id', Auth::id())->first();
      if ($existingApp && $existingApp->ai_match_score) {
        $aiMatch = [
          'score' => $existingApp->ai_match_score,
          'data' => $existingApp->ai_match_data,
          'resume_title' => $candidateResumeTitle ?? 'CV đã nộp',
          'applied' => true,
        ];
      } elseif ($candResume) {
        $cacheKey = "ai_match_v2_{$id}_{$candResume->id}_{$candResume->updated_at?->timestamp}";
        $cachedResult = \Illuminate\Support\Facades\Cache::get($cacheKey);
        if (is_array($cachedResult) && isset($cachedResult['score'])) {
          $aiMatch = [
            'score' => $cachedResult['score'],
            'data' => $cachedResult,
            'resume_title' => $candidateResumeTitle,
            'applied' => false,
          ];
        }
      }
    }

    return view('front.jobDetail', [
      'job' => $job,
      'count' => $count,
      'applications' => $applications,
      'userHasApplied' => $userHasApplied,
      'userResumes' => $userResumes,
      'relatedJobs' => $relatedJobs,
      'aiMatch' => $aiMatch,
      'hasCandidateResume' => $hasCandidateResume,
      'candidateResumeTitle' => $candidateResumeTitle,
    ]);
  }

  /**
   * Phân tích độ phù hợp CV - JD theo yêu cầu (On-Demand AJAX) cho Ứng viên
   */
  public function analyzeAiMatch(Request $request, $id)
  {
    if (!Auth::check() || Auth::user()->role !== 'user') {
      return response()->json([
        'status' => false,
        'message' => 'Vui lòng đăng nhập tài khoản Ứng viên để sử dụng phân tích AI.',
      ], 401);
    }

    $job = Job::where('id', $id)->with(['career', 'jobType'])->first();
    if (!$job) {
      return response()->json([
        'status' => false,
        'message' => 'Không tìm thấy tin tuyển dụng này.',
      ], 404);
    }

    $candResume = Resume::bestForUser(Auth::id());
    if (!$candResume) {
      return response()->json([
        'status' => false,
        'need_cv' => true,
        'message' => 'Bạn chưa có CV trực tuyến. Hãy tạo một mẫu CV để AI có thể phân tích độ phù hợp!',
      ], 422);
    }

    $gemini = app(\App\Services\GeminiService::class);
    $matchResult = $gemini->matchScore($job, $candResume, true);

    $cacheKey = "ai_match_v2_{$id}_{$candResume->id}_{$candResume->updated_at?->timestamp}";
    \Illuminate\Support\Facades\Cache::put($cacheKey, $matchResult, now()->addHours(6));

    // Đồng bộ nếu ứng viên đã ứng tuyển tin này
    $existingApp = JobApplication::where('job_id', $id)->where('user_id', Auth::id())->first();
    if ($existingApp) {
      $existingApp->ai_match_score = $matchResult['score'] ?? $existingApp->ai_match_score;
      $existingApp->ai_match_data = $matchResult;
      $existingApp->save();
    }

    return response()->json([
      'status' => true,
      'score' => (int) ($matchResult['score'] ?? 70),
      'source' => $matchResult['source'] ?? 'heuristic',
      'resume_title' => $candResume->title ?? 'CV trực tuyến',
      'data' => $matchResult,
    ]);
  }

  public function detail_employer(Request $request, $id)
  {
    $job = Job::where([
      'id' => $id,
    ])->with(['jobType', 'career', 'user'])->first();

    if ($job == null) {
      return view('errors.404');
    }

    $hiredCount = JobApplication::where('job_id', $id)->where('status', '3')->count();

    $isApplicationFull = $job->vacancy > 0 && $hiredCount >= $job->vacancy;

    $sort = $request->input('sort', 'latest');

    // Tự động tính điểm AI Match nhanh cho những hồ sơ có đính kèm CV nhưng chưa có điểm (bỏ qua ứng tuyển nhanh không CV)
    $unscoredApps = JobApplication::where('job_id', $id)
      ->whereNull('ai_match_score')
      ->where(function ($q) {
        $q->whereNull('cv_type')->orWhere('cv_type', '!=', 'quick');
      })
      ->where('cv_path', '!=', 'quick:no_cv')
      ->whereNotNull('resume_id')
      ->with('resume')
      ->get();

    if ($unscoredApps->isNotEmpty()) {
      $gemini = app(\App\Services\GeminiService::class);
      foreach ($unscoredApps as $app) {
        if ($app->resume) {
          $matchData = $gemini->matchScore($job, $app->resume, false);
          $app->ai_match_score = $matchData['score'] ?? 70;
          $app->ai_match_data = $matchData;
          $app->save();
        }
      }
    }

    $applicationsQuery = JobApplication::where('job_id', $id)->with(['user', 'resume', 'interviews', 'offer']);

    if ($sort === 'ai_match') {
      $applicationsQuery->orderByRaw('ai_match_score IS NULL, ai_match_score DESC')->orderBy('created_at', 'DESC');
    } else {
      $applicationsQuery->orderBy('created_at', 'DESC');
    }

    $applications = $applicationsQuery->paginate(10)->withQueryString();

    return view('front.jobDetail_employer', [
      'job' => $job,
      'applications' => $applications,
      'isApplicationFull' => $isApplicationFull,
      'currentSort' => $sort,
    ]);
  }

  public function applyJob(Request $request)
  {
    $cvType = $request->input('cv_type', 'upload');

    if ($cvType === 'online') {
      $rules = [
        'resume_id' => 'required|exists:resumes,id',
      ];
      $messages = [
        'resume_id.required' => 'Vui lòng chọn một CV Online để nộp.',
        'resume_id.exists' => 'CV Online đã chọn không hợp lệ.',
      ];
    } elseif ($cvType === 'quick') {
      $rules = [
        'quick_fullname' => 'required|string|min:2|max:150',
        'quick_phone' => ['required', 'string', 'regex:/^[0-9+\s().-]{9,15}$/'],
        'quick_experience' => 'nullable|string|max:100',
        'quick_province' => 'nullable|string|max:120',
        'quick_summary' => 'nullable|string|max:1000',
      ];
      $messages = [
        'quick_fullname.required' => 'Vui lòng nhập họ và tên liên hệ.',
        'quick_phone.required' => 'Vui lòng nhập số điện thoại để nhà tuyển dụng liên hệ.',
        'quick_phone.regex' => 'Số điện thoại không hợp lệ (cần từ 9 đến 15 chữ số).',
      ];
    } else {
      $cvType = 'upload';
      $rules = [
        'cv' => 'required|file|mimes:pdf,doc,docx|max:10240',
      ];
      $messages = [
        'cv.required' => 'Bạn phải tải lên file CV.',
        'cv.file' => 'CV phải là một tệp tin hợp lệ.',
        'cv.mimes' => 'CV phải có định dạng .pdf, .doc hoặc .docx.',
        'cv.max' => 'Dung lượng file CV tối đa là 10MB.',
      ];
    }

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->passes()) {
      $id = $request->id;
      $job = Job::where('id', $id)->first();

      if ($job == null) {
        return response()->json([
          'status' => false,
          'message' => 'Không tìm thấy công việc.',
        ]);
      }

      if ($job->status != 1 || (!empty($job->expiration_date) && \Carbon\Carbon::parse($job->expiration_date)->endOfDay()->isPast())) {
        return response()->json([
          'status' => false,
          'message' => 'Tin tuyển dụng này đã hết hạn hoặc tạm dừng nhận hồ sơ.',
        ]);
      }

      if ($cvType === 'quick' && empty($job->allow_no_cv)) {
        return response()->json([
          'status' => false,
          'message' => 'Tin tuyển dụng này yêu cầu nộp CV Online hoặc tải file CV.',
        ]);
      }

      $employer_id = $job->user_id;

      if ($employer_id == Auth::user()->id) {
        return response()->json([
          'status' => false,
          'message' => 'Bạn không thể nộp đơn vào công việc của riêng bạn.',
        ]);
      }

      $jobApplicationCount = JobApplication::where([
        'user_id' => Auth::user()->id,
        'job_id' => $id
      ])->count();

      if ($jobApplicationCount > 0) {
        return response()->json([
          'status' => false,
          'message' => 'Bạn đã nộp đơn công việc này trước đó.',
        ]);
      }

      $filename = null;
      $resumeId = null;
      $quickApplyData = null;

      if ($cvType === 'online') {
        $resume = Resume::where('id', $request->resume_id)->where('user_id', Auth::id())->first();
        if (!$resume) {
          return response()->json([
            'status' => false,
            'message' => 'CV Online không tồn tại hoặc không thuộc sở hữu của bạn.',
          ]);
        }
        $resumeId = $resume->id;
      } elseif ($cvType === 'quick') {
        $quickPhone = trim((string) $request->input('quick_phone'));
        $quickApplyData = [
          'fullname' => trim((string) $request->input('quick_fullname')),
          'phone' => $quickPhone,
          'email' => Auth::user()->email,
          'experience' => trim((string) $request->input('quick_experience', 'Chưa có kinh nghiệm')),
          'province' => trim((string) $request->input('quick_province', Auth::user()->province ?? '')),
          'summary' => trim((string) $request->input('quick_summary', '')),
        ];
        // Tự động bổ sung SĐT cho hồ sơ tài khoản nếu trước đó chưa cập nhật
        if (empty(Auth::user()->mobile) && $quickPhone !== '') {
          User::where('id', Auth::id())->update(['mobile' => $quickPhone]);
        }
      } else {
        if ($request->hasFile('cv')) {
          $file = $request->file('cv');
          $filename = Auth::user()->email . '_' . time() . '.' . $file->getClientOriginalExtension();
          $destinationPath = public_path('/assets/user/CV');
          $file->move($destinationPath, $filename);
        }
      }

      $application = new JobApplication();
      $application->job_id = $id;
      $application->user_id = Auth::user()->id;
      $application->employer_id = $employer_id;
      $application->applied_date = now();
      $application->cv_type = $cvType;
      $coverInput = $request->filled('cover_letter')
        ? mb_substr(trim($request->input('cover_letter')), 0, 2000)
        : (($cvType === 'quick' && !empty($quickApplyData['summary'])) ? mb_substr($quickApplyData['summary'], 0, 2000) : null);
      $application->cover_letter = $coverInput;
      $application->quick_apply_data = $quickApplyData;
      $application->resume_id = $resumeId;
      $application->cv_path = $cvType === 'quick'
        ? 'quick:no_cv'
        : ($filename ?? ('online:' . $resumeId));
      $application->status = "0";

      // Chỉ chấm điểm AI Match khi ứng viên thực sự nộp kèm CV Online (ứng tuyển nhanh không CV sẽ để trống điểm AI, không tự lấy CV ngành khác)
      if ($cvType === 'quick') {
        $application->ai_match_score = null;
        $application->ai_match_data = null;
      } else {
        $resumeToScore = $resumeId ? Resume::find($resumeId) : null;
        if ($resumeToScore) {
          try {
            $matchData = null;
            $cacheKey = "ai_match_v2_{$id}_{$resumeToScore->id}_{$resumeToScore->updated_at?->timestamp}";
            $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if (is_array($cached) && isset($cached['score'])) {
              $matchData = $cached;
            }
            if (!$matchData) {
              $gemini = app(\App\Services\GeminiService::class);
              // Dùng bộ tính điểm nhanh nội bộ (< 5ms) để nộp hồ sơ phản hồi tức thì;
              // nếu ứng viên đã bấm "Phân tích AI" trước đó thì lấy luôn kết quả AI từ Cache phía trên.
              $matchData = $gemini->matchScore($job, $resumeToScore, false);
            }
            $application->ai_match_score = $matchData['score'] ?? 75;
            $application->ai_match_data = $matchData;
          } catch (\Throwable $e) {
            \Log::warning('Lỗi tính AI Match khi nộp hồ sơ: ' . $e->getMessage());
          }
        }
      }

      $application->save();

      NotificationEmployer::create([
        'employer_id' => $employer_id,
        'job_notification_id' => $id,
        'user_id' => Auth::user()->id,
        'type' => 'applied',
      ]);

      // Gửi Realtime (Pusher) + Email SMTP ở tiến trình nền để không chặn phản hồi nộp hồ sơ
      try {
        $phpBin = PHP_BINARY ?: 'php';
        $artisanPath = base_path('artisan');
        $appId = (int) $application->id;
        if (PHP_OS_FAMILY === 'Windows') {
          $bgCmd = 'start /B "" "' . $phpBin . '" "' . $artisanPath . '" app:send-application-notification ' . $appId . ' > NUL 2>&1';
          $proc = @popen($bgCmd, 'r');
          if (is_resource($proc)) {
            @pclose($proc);
          }
        } else {
          @exec(escapeshellarg($phpBin) . ' ' . escapeshellarg($artisanPath) . ' app:send-application-notification ' . $appId . ' > /dev/null 2>&1 &');
        }
      } catch (\Throwable $bgEx) {
        \Log::warning('Không thể chạy tiến trình nền gửi thông báo ứng tuyển: ' . $bgEx->getMessage());
      }

      return response()->json([
        'status' => true,
        'message' => 'Nộp hồ sơ thành công! Nhà tuyển dụng sẽ sớm liên hệ với bạn.',
      ]);
    } else {
      return response()->json([
        'status' => false,
        'errors' => $validator->errors()->first(),
      ]);
    }
  }

  public function saveJob(Request $request)
  {
    if (!Auth::check()) {
      $message = "Bạn cần đăng nhập để thực hiện chức năng này.";
      return response()->json([
        'status' => false,
        'message' => $message,
      ]);
    }

    $id = $request->id;

    $job = Job::find($id);

    if ($job == null) {
      $message = "Không tìm thấy công việc";
      return response()->json([
        'status' => false,
        'message' => $message,
      ]);
    }

    // Check if user already saved the job
    $savedJob = SavedJob::where([
      'user_id' => Auth::user()->id,
      'job_id' => $id,
    ])->first();

    if ($savedJob) {
      // Nếu đã lưu thì xóa công việc khỏi danh sách yêu thích
      $savedJob->delete();
      $message = "Đã hủy yêu thích";
      return response()->json([
        'status' => true,
        'action' => 'unsaved',
        'message' => $message,
      ]);
    } else {
      // Nếu chưa lưu thì thêm vào danh sách yêu thích
      $newSavedJob = new SavedJob;
      $newSavedJob->job_id = $id;
      $newSavedJob->user_id = Auth::user()->id;
      $newSavedJob->save();

      $message = "Đã thêm vào mục công việc yêu thích";
      return response()->json([
        'status' => true,
        'action' => 'saved',
        'message' => $message,
      ]);
    }
  }

  public function downloadCv($cvPath)
  {
    $file = public_path('assets/user/CV/' . $cvPath);

    if (!file_exists($file)) {
      return back()->with('toastr', ['error' => 'File CV không tồn tại hoặc đã bị xóa']);
    }

    $this->trackCvViewed($cvPath);

    return response()->download($file);
  }

  public function viewCv($cvPath)
  {
    $file = public_path('assets/user/CV/' . $cvPath);

    if (!file_exists($file)) {
      return back()->with('toastr', ['error' => 'File CV không tồn tại hoặc đã bị xóa']);
    }

    $this->trackCvViewed($cvPath);

    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if ($extension === 'pdf') {
      return response()->file($file, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . basename($file) . '"'
      ]);
    }

    return response()->download($file);
  }

  /**
   * Tự động ghi nhận thời gian NTD mở xem CV và gửi thông báo cho ứng viên
   */
  private function trackCvViewed($cvPath)
  {
    if (Auth::check() && Auth::user()->role === 'employer') {
      $application = JobApplication::where('cv_path', $cvPath)
        ->where('employer_id', Auth::id())
        ->with('job')
        ->first();

      if ($application && empty($application->viewed_at)) {
        $application->viewed_at = now();
        if ($application->status == '0') {
          $application->status = '1'; // Đã xem / tiếp nhận
        }
        $application->save();

        try {
          $jobTitle = $application->job->title ?? 'công việc';
          $companyName = Auth::user()->company_name ?? (Auth::user()->fullname ?? 'Nhà tuyển dụng');
          $viewedMsg = "{$companyName} vừa mở xem hồ sơ ứng tuyển của bạn cho vị trí: {$jobTitle}.";
          \DB::table('notifications_user')->insert([
            'user_id' => $application->user_id,
            'job_notification_id' => $application->id,
            'message' => $viewedMsg,
            'type' => 'viewed',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
          \App\Events\RealtimeNotification::push(
            (int) $application->user_id,
            'Nhà tuyển dụng đã xem CV',
            $viewedMsg,
            route('account.myJobApplication'),
            'info'
          );
        } catch (\Throwable $e) {}
      }
    }
  }

  public function processApplication(Request $request)
  {
    $application = JobApplication::with(['job', 'user', 'employer', 'interviews'])->find($request->id);

    if (!$application) {
      return redirect()->back()->with('toastr', ['error' => 'Không tìm thấy hồ sơ ứng tuyển!']);
    }

    if (Auth::check() && Auth::user()->role !== 'admin' && (int) $application->employer_id !== (int) Auth::id()) {
      return redirect()->back()->with('toastr', ['error' => 'Bạn không có quyền xử lý hồ sơ này!']);
    }

    if ($request->has('approval_status')) {
      $status = (string) $request->approval_status;
      $wasAlreadyHired = ((string) $application->status === '3');

      // Kiểm soát vượt chỉ tiêu tuyển dụng trước khi chốt Trúng tuyển (status = 3)
      if ($status === '3' && !$wasAlreadyHired && $application->job) {
        $vacancy = (int) ($application->job->vacancy ?? 0);
        $currentHired = JobApplication::where('job_id', $application->job_id)
          ->where('status', '3')
          ->count();
        if ($vacancy > 0 && $currentHired >= $vacancy) {
          return redirect(url()->previous())->with('toastr', [
            'error' => "Vị trí này đã tuyển đủ chỉ tiêu ({$currentHired}/{$vacancy} người). Không thể chốt thêm ứng viên trúng tuyển vượt chỉ tiêu — vui lòng tăng Số lượng cần tuyển trong phần Sửa tin nếu muốn tuyển thêm.",
          ]);
        }
      }

      $application->status = $status;

      // Tự động ghi nhận đã xem nếu chưa có
      if (empty($application->viewed_at)) {
        $application->viewed_at = now();
      }

      $evaluationNotes = trim((string) $request->input('evaluation_notes', ''));
      $latestInterview = $application->interviews()->reorder('round_number', 'desc')->first();

      $eventType = 'status_update';
      $currentRoundNumber = $latestInterview ? (int) $latestInterview->round_number : 1;
      $currentRoundName = $latestInterview?->round_name ?: \App\Models\Interview::defaultRoundName(1);
      $passedRoundNumber = 0;
      $passedRoundName = '';
      $failedRoundName = '';

      $savedInterview = $latestInterview;
      // 1. Trạng thái Mời phỏng vấn (status = 2) — Hỗ trợ nhiều vòng (Vòng 1, Vòng 2, Vòng 3...)
      if ($status === '2') {
        $advanceRound = $request->boolean('advance_round');
        $requestedRound = (int) $request->input('round_number', 0);

        if ($advanceRound && $latestInterview) {
          // Chốt ĐỖ vòng hiện tại và tạo vòng tiếp theo
          $latestInterview->result = 'passed';
          if ($evaluationNotes !== '') {
            $latestInterview->evaluation_notes = $evaluationNotes;
          }
          $latestInterview->save();

          $passedRoundNumber = (int) $latestInterview->round_number;
          $passedRoundName = $latestInterview->round_name ?: \App\Models\Interview::defaultRoundName($passedRoundNumber);
          $targetRound = max($requestedRound, $passedRoundNumber + 1);
          $eventType = 'next_round';
        } elseif ($latestInterview && $requestedRound > (int) $latestInterview->round_number) {
          // Người dùng chọn trực tiếp vòng cao hơn (VD: đang Vòng 1, chọn tạo Vòng 2) -> tự chốt ĐỖ các vòng trước
          $latestInterview->result = 'passed';
          if ($evaluationNotes !== '') {
            $latestInterview->evaluation_notes = $evaluationNotes;
          }
          $latestInterview->save();

          \App\Models\Interview::where('job_application_id', $application->id)
            ->where('round_number', '<', $requestedRound)
            ->where('result', 'pending')
            ->update(['result' => 'passed']);

          $passedRoundNumber = (int) $latestInterview->round_number;
          $passedRoundName = $latestInterview->round_name ?: \App\Models\Interview::defaultRoundName($passedRoundNumber);
          $targetRound = $requestedRound;
          $eventType = 'next_round';
        } else {
          $targetRound = $requestedRound > 0 ? $requestedRound : ($latestInterview ? (int) $latestInterview->round_number : 1);
          $eventType = 'interview';
        }

        $targetRoundName = trim((string) $request->input('round_name', ''));
        if ($targetRoundName === '') {
          $targetRoundName = \App\Models\Interview::defaultRoundName($targetRound);
        }

        $savedInterview = \App\Models\Interview::updateOrCreate(
          [
            'job_application_id' => $application->id,
            'round_number' => $targetRound,
          ],
          [
            'round_name' => $targetRoundName,
            'result' => 'pending',
            'interview_date' => !empty($request->interview_date) ? $request->interview_date : null,
            'interview_type' => !empty($request->interview_type) ? $request->interview_type : 'offline',
            'interview_location' => !empty($request->interview_location) ? trim($request->interview_location) : null,
            'interview_contact' => !empty($request->interview_contact) ? trim($request->interview_contact) : null,
            'interview_notes' => !empty($request->interview_notes) ? trim($request->interview_notes) : null,
            'candidate_response' => 'pending',
            'candidate_response_note' => null,
            'responded_at' => null,
          ]
        );

        $currentRoundNumber = $targetRound;
        $currentRoundName = $targetRoundName;
        $application->unsetRelation('interview');
        $application->unsetRelation('interviews');
      } elseif ($status === '3') {
        // Trúng tuyển chính thức -> Đánh dấu TẤT CẢ các vòng phỏng vấn chưa chốt là ĐẠT
        \App\Models\Interview::where('job_application_id', $application->id)
          ->where('result', '!=', 'passed')
          ->update(['result' => 'passed']);

        if ($latestInterview && $evaluationNotes !== '') {
          $latestInterview->evaluation_notes = $evaluationNotes;
          $latestInterview->save();
        }

        // Lưu thông tin Thư mời nhận việc vào bảng chuẩn 3NF `job_offers`
        $existingOffer = \App\Models\JobOffer::where('job_application_id', $application->id)->first();
        $offerPayload = [
          'start_date' => $request->filled('offer_start_date')
            ? $request->input('offer_start_date')
            : ($existingOffer?->start_date),
          'salary' => $request->has('offer_salary')
            ? (trim((string) $request->input('offer_salary')) ?: ($existingOffer?->salary ?: ($application->job?->salary ?: null)))
            : ($existingOffer?->salary ?: ($application->job?->salary ?: null)),
          'probation' => $request->has('offer_probation')
            ? (trim((string) $request->input('offer_probation')) ?: null)
            : ($existingOffer?->probation),
          'location' => $request->has('offer_location')
            ? (trim((string) $request->input('offer_location')) ?: ($existingOffer?->location ?: ($application->job?->location_detail ?: ($application->employer?->location_detail ?: null))))
            : ($existingOffer?->location ?: ($application->job?->location_detail ?: ($application->employer?->location_detail ?: null))),
          'contact' => $request->has('offer_contact')
            ? (trim((string) $request->input('offer_contact')) ?: null)
            : ($existingOffer?->contact),
          'notes' => $request->has('offer_notes')
            ? (trim((string) $request->input('offer_notes')) ?: null)
            : ($existingOffer?->notes),
        ];

        if (!$existingOffer || $request->filled('offer_start_date') || $request->filled('offer_salary')) {
          $offerPayload['candidate_response'] = 'pending';
          $offerPayload['candidate_response_note'] = null;
          $offerPayload['responded_at'] = null;
        }

        \App\Models\JobOffer::updateOrCreate(
          ['job_application_id' => $application->id],
          $offerPayload
        );

        $application->unsetRelation('interview');
        $application->unsetRelation('interviews');
        $application->unsetRelation('offer');
        $application->load('offer');
        $eventType = 'hired';
      } elseif ($status === '4') {
        // Chưa phù hợp -> Nếu đang trong vòng phỏng vấn thì đánh dấu vòng đó KHÔNG ĐẠT
        if ($latestInterview && $latestInterview->result === 'pending') {
          $latestInterview->result = 'failed';
          if ($evaluationNotes !== '') {
            $latestInterview->evaluation_notes = $evaluationNotes;
          }
          $latestInterview->save();
          $failedRoundName = $latestInterview->round_name ?: \App\Models\Interview::defaultRoundName((int) $latestInterview->round_number);
          $application->unsetRelation('interview');
          $application->unsetRelation('interviews');
        }
        $eventType = 'rejected';
      }

      $type = 'approved';
      $defaultMsg = 'Nhà tuyển dụng đã cập nhật trạng thái hồ sơ của bạn.';
      $dateFormatted = !empty($request->interview_date) ? \Carbon\Carbon::parse($request->interview_date)->format('H:i d/m/Y') : '';

      if ($status === '2') {
        $type = 'interview';
        if ($eventType === 'next_round' && $passedRoundNumber > 0) {
          $defaultMsg = "Chúc mừng bạn đã ĐỖ Vòng {$passedRoundNumber}! Nhà tuyển dụng mời bạn tiếp tục tham gia {$currentRoundName}"
            . ($dateFormatted ? " vào lúc {$dateFormatted}" : "") . ".";
        } else {
          $defaultMsg = "Bạn nhận được lời mời tham gia {$currentRoundName}"
            . ($dateFormatted ? " vào lúc {$dateFormatted}" : "") . "!";
        }
      } elseif ($status === '3') {
        $type = 'hired';
        $offerStartFormatted = !empty($application->offer_start_date)
          ? \Carbon\Carbon::parse($application->offer_start_date)->format('H:i d/m/Y')
          : '';
        $defaultMsg = "Chúc mừng! Bạn đã TRÚNG TUYỂN vị trí: " . ($application->job->title ?? '')
          . ($offerStartFormatted ? " — Lịch nhận việc: {$offerStartFormatted}" : '')
          . (!empty($application->offer_salary) ? " — Mức lương: {$application->offer_salary}" : '') . ".";
      } elseif ($status === '4') {
        $type = 'rejected';
        $defaultMsg = $failedRoundName !== ''
          ? "Cảm ơn bạn đã tham gia {$failedRoundName}. Rất tiếc hiện tại hồ sơ chưa phù hợp với vị trí này."
          : "Cảm ơn bạn đã ứng tuyển. Rất tiếc hiện tại hồ sơ chưa phù hợp với vị trí này.";
      }

      $finalUserNotifMsg = !empty($request->message) ? trim($request->message) : $defaultMsg;
      \DB::table('notifications_user')->insert([
        'user_id' => $application->user_id,
        'job_notification_id' => $application->id,
        'message' => $finalUserNotifMsg,
        'type' => $type,
        'created_at' => now(),
        'updated_at' => now(),
      ]);

      \App\Events\RealtimeNotification::push(
        (int) $application->user_id,
        $status === '2' ? 'Lời mời phỏng vấn mới' : ($status === '3' ? 'Chúc mừng trúng tuyển!' : 'Cập nhật hồ sơ ứng tuyển'),
        $finalUserNotifMsg,
        route('account.myJobApplication'),
        $status === '3' ? 'success' : ($status === '4' ? 'warning' : 'info')
      );

      $application->save();

      // Tự động đóng tin tuyển dụng sang trạng thái Đủ chỉ tiêu (status = 3) ngay khi số người trúng tuyển đạt đủ vacancy
      $autoClosedQuotaMsg = '';
      if ($status === '3' && $application->job) {
        $vacancy = (int) ($application->job->vacancy ?? 0);
        $newHiredCount = JobApplication::where('job_id', $application->job_id)
          ->where('status', '3')
          ->count();
        if ($vacancy > 0 && $newHiredCount >= $vacancy && (int) $application->job->status === 1) {
          $application->job->status = 3;
          $application->job->save();
          $autoClosedQuotaMsg = " Tin tuyển dụng đã đạt đủ chỉ tiêu ({$newHiredCount}/{$vacancy}) và tự động đóng nhận hồ sơ!";
        }
      }

      // Gửi Email HTML tới địa chỉ Gmail thật của ứng viên và lưu nhật ký vào bảng `email_logs`
      $mailSent = false;
      $mailFailed = false;
      if (in_array($status, ['2', '3', '4'], true) && !empty($application->user?->email)) {
        $companyName = $application->job?->company_name
          ?: ($application->employer?->company_name ?: ($application->employer?->fullname ?: 'Doanh nghiệp'));

        $roundsHistory = $application->interviews()->orderBy('round_number', 'asc')->get()->map(function ($iv) {
          return [
            'round_number' => $iv->round_number,
            'round_name' => $iv->round_name ?: \App\Models\Interview::defaultRoundName((int) $iv->round_number),
            'result' => $iv->result ?? 'pending',
            'interview_date' => $iv->interview_date ? \Carbon\Carbon::parse($iv->interview_date)->format('H:i d/m/Y') : '',
          ];
        })->toArray();

        $mailable = new \App\Mail\ApplicationStatusMail([
          'status' => $status,
          'event_type' => $eventType,
          'round_number' => $currentRoundNumber,
          'round_name' => $currentRoundName,
          'passed_round_number' => $passedRoundNumber,
          'passed_round_name' => $passedRoundName,
          'failed_round_name' => $failedRoundName,
          'evaluation_notes' => $evaluationNotes,
          'rounds_history' => $roundsHistory,
          'candidate_name' => $application->user->fullname ?: 'Ứng viên',
          'company_name' => $companyName,
          'employer_email' => $application->employer?->email ?? '',
          'job_title' => $application->job->title ?? 'Vị trí tuyển dụng',
          'interview_date' => $dateFormatted,
          'interview_type' => $request->interview_type ?: 'offline',
          'interview_location' => trim((string) $request->interview_location),
          'interview_contact' => trim((string) $request->interview_contact),
          'interview_notes' => trim((string) $request->interview_notes),
          'offer_start_date' => !empty($application->offer_start_date) ? \Carbon\Carbon::parse($application->offer_start_date)->format('H:i d/m/Y') : '',
          'offer_salary' => (string) ($application->offer_salary ?? ''),
          'offer_probation' => (string) ($application->offer_probation ?? ''),
          'offer_location' => (string) ($application->offer_location ?? ''),
          'offer_contact' => (string) ($application->offer_contact ?? ''),
          'offer_notes' => (string) ($application->offer_notes ?? ''),
          'custom_message' => trim((string) $request->message),
          'action_url' => route('account.myJobApplication'),
        ]);

        $mailSubject = $mailable->envelope()->subject;
        $mailSummary = !empty($request->message) ? trim((string) $request->message) : $defaultMsg;

        try {
          \Illuminate\Support\Facades\Mail::to($application->user->email)->send($mailable);
          $mailSent = true;

          \App\Models\EmailLog::create([
            'job_application_id' => $application->id,
            'interview_id' => $savedInterview?->id,
            'sender_id' => Auth::id(),
            'recipient_id' => $application->user_id,
            'recipient_email' => $application->user->email,
            'event_type' => $eventType,
            'round_number' => $status === '2' || $savedInterview ? $currentRoundNumber : null,
            'subject' => $mailSubject,
            'body_summary' => $mailSummary,
            'status' => 'sent',
            'error_message' => null,
            'sent_at' => now(),
          ]);
        } catch (\Throwable $e) {
          $mailFailed = true;
          \Illuminate\Support\Facades\Log::warning('Không gửi được email thông báo tuyển dụng tới ' . $application->user->email . ': ' . $e->getMessage());

          try {
            \App\Models\EmailLog::create([
              'job_application_id' => $application->id,
              'interview_id' => $savedInterview?->id,
              'sender_id' => Auth::id(),
              'recipient_id' => $application->user_id,
              'recipient_email' => $application->user->email,
              'event_type' => $eventType,
              'round_number' => $status === '2' || $savedInterview ? $currentRoundNumber : null,
              'subject' => $mailSubject,
              'body_summary' => $mailSummary,
              'status' => 'failed',
              'error_message' => mb_substr($e->getMessage(), 0, 1000),
              'sent_at' => null,
            ]);
          } catch (\Throwable $logEx) {}
        }
      }

      if ($mailSent) {
        $toastMsg = ($eventType === 'next_round'
          ? "Đã chốt ĐỖ Vòng {$passedRoundNumber}, hẹn lịch Vòng {$currentRoundNumber} & gửi Gmail tới {$application->user->email}!"
          : "Cập nhật tiến trình thành công & đã gửi email thông báo tới {$application->user->email}!") . $autoClosedQuotaMsg;
        return redirect(url()->previous())->with('toastr', ['success' => $toastMsg]);
      }

      if ($mailFailed) {
        return redirect(url()->previous())->with('toastr', [
          'warning' => 'Đã lưu tiến trình phỏng vấn trên web, nhưng gửi Gmail thất bại (hãy kiểm tra lại cấu hình SMTP Gmail trong file .env).' . $autoClosedQuotaMsg,
        ]);
      }

      return redirect(url()->previous())->with('toastr', ['success' => 'Cập nhật trạng thái và tiến trình hồ sơ thành công!' . $autoClosedQuotaMsg]);
    }

    return redirect(url()->previous())->with('toastr', ['success' => 'Đã lưu thông tin hồ sơ!']);
  }

  public function destroy($id)
  {
    $notification = NotificationUser::find($id);
    if ($notification && $notification->user_id == auth()->id()) {
      $notification->delete();
      return redirect()->back();
    }
    return redirect()->back()->with('toastr', ['error' => 'Có lỗi xảy ra. Vui lòng thử lại.']);
  }

  public function delete_notification_Employer($id)
  {
    $notification = NotificationEmployer::find($id);
    if ($notification && $notification->employer_id  == auth()->id()) {
      $notification->delete();
      return redirect()->back();
    }
    return redirect()->back()->with('toastr', ['error' => 'Có lỗi xảy ra. Vui lòng thử lại.']);
  }

  /**
   * Xuất danh sách ứng viên nộp hồ sơ ra file Excel (.csv UTF-8 có BOM không lỗi tiếng Việt)
   */
  public function exportApplicationsCsv($id)
  {
    $job = Job::findOrFail($id);

    if (!Auth::check() || (Auth::id() != $job->user_id && Auth::user()->role !== 'admin')) {
      abort(403, 'Bạn không có quyền xuất dữ liệu này.');
    }

    $applications = JobApplication::where('job_id', $id)
      ->with(['user', 'resume'])
      ->orderByRaw('ai_match_score IS NULL, ai_match_score DESC')
      ->orderBy('created_at', 'DESC')
      ->get();

    $fileName = 'Ung_vien_Job_' . $job->id . '_' . date('dmY_His') . '.csv';

    $headers = [
      'Content-Type' => 'text/csv; charset=UTF-8',
      'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
    ];

    $callback = function () use ($applications, $job) {
      $file = fopen('php://output', 'w');
      // Ghi BOM UTF-8 để Microsoft Excel hiển thị đúng dấu tiếng Việt
      fwrite($file, "\xEF\xBB\xBF");

      fputcsv($file, [
        'STT',
        'Họ và tên ứng viên',
        'Email',
        'Số điện thoại',
        'Phòng ban / Bộ phận',
        'Vị trí ứng tuyển',
        'Điểm AI Match (%)',
        'Hình thức CV',
        'Ngày nộp',
        'Trạng thái hồ sơ',
        'Lịch hẹn phỏng vấn',
        'Ghi chú nội bộ HR',
        'Thư giới thiệu (Cover Letter)',
      ]);

      $statusLabels = [
        '0' => 'Đang chờ duyệt',
        '1' => 'Đã tiếp nhận',
        '2' => 'Mời phỏng vấn',
        '3' => 'Trúng tuyển',
        '4' => 'Chưa phù hợp',
      ];

      foreach ($applications as $idx => $app) {
        $statusText = $statusLabels[(string) $app->status] ?? 'Đang chờ duyệt';
        $interviewText = !empty($app->interview_date)
          ? \Carbon\Carbon::parse($app->interview_date)->format('H:i d/m/Y') . ' (' . ($app->interview_type === 'online' ? 'Online' : 'Trực tiếp') . ')'
          : '';
        if ($app->cv_type === 'quick' || $app->cv_path === 'quick:no_cv') {
          $cvKind = 'Hồ sơ nhanh (Không CV)';
        } elseif ($app->cv_type === 'online' || $app->resume_id || str_starts_with((string) $app->cv_path, 'online:')) {
          $cvKind = 'CV Online';
        } else {
          $cvKind = 'File tải lên';
        }

        fputcsv($file, [
          $idx + 1,
          $app->user->fullname ?? 'Ứng viên',
          $app->user->email ?? '',
          $app->user->mobile ?? 'Chưa cập nhật',
          $job->department ?: 'Chưa phân phòng ban',
          strip_tags($job->title),
          $app->ai_match_score ? ($app->ai_match_score . '%') : 'Chưa tính',
          $cvKind,
          !empty($app->applied_date) ? \Carbon\Carbon::parse($app->applied_date)->format('d/m/Y H:i') : '',
          $statusText,
          $interviewText,
          $app->hr_note ?? '',
          $app->cover_letter ?? '',
        ]);
      }

      fclose($file);
    };

    return response()->stream($callback, 200, $headers);
  }

  /**
   * So khớp mức lương thực tế trong CSDL với khoảng lương tìm kiếm
   */
  private function matchSalaryRange($salaryStr, $range)
  {
    if (empty($salaryStr)) {
      return $range === 'negotiable';
    }

    $s = mb_strtolower(trim($salaryStr));
    $isNegotiable = (bool) preg_match('/(thương lượng|cạnh tranh|thỏa thuận|thoa thuan)/u', $s);

    if ($range === 'negotiable') {
      return $isNegotiable;
    }

    if ($isNegotiable) {
      return false;
    }

    $min = 0;
    $max = 0;

    // 1. Lương ngoại tệ USD ($)
    if (strpos($s, '$') !== false) {
      preg_match_all('/(\d+)/', $s, $matches);
      if (!empty($matches[0])) {
        $vals = array_map('intval', $matches[0]);
        // Quy đổi ước tính sang triệu VNĐ (vd: 1000$ ~ 25 triệu)
        $min = min($vals) * 0.025;
        $max = max($vals) * 0.025;
      }
    }
    // 2. Lương dạng số có dấu chấm (vd: 5.000.000 - 25.000.000 hoặc 20.000.000 VND)
    elseif (preg_match('/\d{1,3}\.\d{3}\.\d{3}/', $s)) {
      preg_match_all('/(\d{1,3})\.000\.000/', $s, $m);
      if (!empty($m[1])) {
        $vals = array_map('intval', $m[1]);
        $min = min($vals);
        $max = max($vals);
      }
    }
    // 3. Lương số nguyên thuần túy (vd: 6000000, 20000000)
    elseif (preg_match('/^\d{7,10}$/', $s)) {
      $val = intval($s) / 1000000;
      $min = $val;
      $max = $val;
    }
    // 4. Lương chữ hoặc số kèm triệu/tr (vd: 18 triệu - 20 triệu, 5-7 triệu, 15 - 30tr)
    else {
      preg_match_all('/(\d+)/', $s, $m);
      if (!empty($m[1])) {
        $vals = array_map('intval', $m[1]);
        $vals = array_filter($vals, function ($v) {
          return $v > 0 && $v < 1000;
        });
        if (!empty($vals)) {
          $min = min($vals);
          $max = max($vals);
        }
      }
    }

    if ($min == 0 && $max == 0) {
      return false;
    }

    switch ($range) {
      case 'under_10':
        return $min < 10;
      case '10_15':
        return ($min <= 15 && $max >= 10);
      case '15_20':
        return ($min <= 20 && $max >= 15);
      case '20_25':
        return ($min <= 25 && $max >= 20);
      case 'above_25':
        return $max >= 25;
      default:
        return true;
    }
  }
}