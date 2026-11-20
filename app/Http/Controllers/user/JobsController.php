<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Mail\JobNotificationEmail;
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
use Illuminate\Support\Facades\Mail;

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

    // Lọc theo Ngành nghề
    $career = $request->career ?? $request->category;
    if (!empty($career)) {
      $jobs = $jobs->where('career_id', $career);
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

    // Lọc "Việc làm dành riêng cho bạn" dựa trên CV Online mặc định của ứng viên
    $isRecommendedMode = $request->boolean('recommended');
    $recommendedResume = null;
    if ($isRecommendedMode && Auth::check()) {
      $recommendedResume = Resume::where('user_id', Auth::id())
        ->orderBy('is_default', 'DESC')
        ->orderBy('updated_at', 'DESC')
        ->first();

      if ($recommendedResume) {
        $terms = [];
        if (!empty($recommendedResume->candidate_title)) {
          foreach (preg_split('/[\s,\/\-]+/u', trim($recommendedResume->candidate_title)) as $word) {
            if (mb_strlen($word) >= 3) {
              $terms[] = $word;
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

    // Sắp xếp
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
      'recommendedResume' => $recommendedResume,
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

    // AI CV Match Score cho Ứng viên đã đăng nhập
    $aiMatch = null;
    if (Auth::check() && Auth::user()->role === 'user') {
      $existingApp = JobApplication::where('job_id', $id)->where('user_id', Auth::id())->first();
      if ($existingApp && $existingApp->ai_match_score) {
        $aiMatch = [
          'score' => $existingApp->ai_match_score,
          'data' => $existingApp->ai_match_data,
          'applied' => true,
        ];
      } else {
        $candResume = Resume::where('user_id', Auth::id())->orderBy('is_default', 'DESC')->first();
        if ($candResume) {
          $cacheKey = "ai_match_{$id}_{$candResume->id}";
          $matchResult = \Illuminate\Support\Facades\Cache::remember($cacheKey, now()->addHours(6), function () use ($job, $candResume) {
            $gemini = app(\App\Services\GeminiService::class);
            return $gemini->matchScore($job, $candResume);
          });
          $aiMatch = [
            'score' => $matchResult['score'] ?? 75,
            'data' => $matchResult,
            'resume_title' => $candResume->title ?? 'CV Online',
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

    $applicationCount = JobApplication::where('job_id', $id)->count();

    $isApplicationFull = $applicationCount == $job->vacancy;

    $sort = $request->input('sort', 'latest');
    $applicationsQuery = JobApplication::where('job_id', $id)->with(['user', 'resume']);

    if ($sort === 'ai_match') {
      $applicationsQuery->orderByRaw('ai_match_score IS NULL, ai_match_score DESC');
    } else {
      $applicationsQuery->orderBy('created_at', 'DESC');
    }

    $applications = $applicationsQuery->get();

    // Tự động tính điểm AI Match cho các ứng viên chưa có điểm
    $gemini = app(\App\Services\GeminiService::class);
    foreach ($applications as $app) {
      if ($app->ai_match_score === null) {
        $resumeToScore = $app->resume ?? Resume::where('user_id', $app->user_id)->orderBy('is_default', 'DESC')->first();
        if ($resumeToScore) {
          $matchData = $gemini->matchScore($job, $resumeToScore);
          $app->ai_match_score = $matchData['score'] ?? 70;
          $app->ai_match_data = $matchData;
          $app->save();
        }
      }
    }

    // Nếu vừa tính điểm mới và đang sort theo AI, sắp xếp lại collection
    if ($sort === 'ai_match') {
      $applications = $applications->sortByDesc('ai_match_score')->values();
    }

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
    } else {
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

      if ($cvType === 'online') {
        $resume = Resume::where('id', $request->resume_id)->where('user_id', Auth::id())->first();
        if (!$resume) {
          return response()->json([
            'status' => false,
            'message' => 'CV Online không tồn tại hoặc không thuộc sở hữu của bạn.',
          ]);
        }
        $resumeId = $resume->id;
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
      $application->cover_letter = $request->filled('cover_letter') ? mb_substr(trim($request->input('cover_letter')), 0, 2000) : null;
      $application->resume_id = $resumeId;
      $application->cv_path = $filename ?? ('online:' . $resumeId);
      $application->status = "0";

      // Tự động tính điểm AI Match Score ngay khi nộp hồ sơ
      $resumeToScore = null;
      if ($resumeId) {
        $resumeToScore = Resume::find($resumeId);
      } else {
        $resumeToScore = Resume::where('user_id', Auth::id())->orderBy('is_default', 'DESC')->first();
      }
      if ($resumeToScore) {
        try {
          $gemini = app(\App\Services\GeminiService::class);
          $matchData = $gemini->matchScore($job, $resumeToScore);
          $application->ai_match_score = $matchData['score'] ?? 75;
          $application->ai_match_data = $matchData;
        } catch (\Throwable $e) {
          \Log::warning('Lỗi tính AI Match khi nộp hồ sơ: ' . $e->getMessage());
        }
      }

      $application->save();

      NotificationEmployer::create([
        'employer_id' => $employer_id,
        'job_notification_id' => $id,
        'user_id' => Auth::user()->id,
        'type' => 'applied',
      ]);

      try {
        $employer = User::where('id', $employer_id)->first();
        $mailData = [
          'employer' => $employer,
          'user' => Auth::user(),
          'job' => $job,
        ];
        Mail::to($employer->email)->send(new JobNotificationEmail($mailData));
      } catch (\Throwable $e) {
        // Mail error shouldn't fail application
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
          \DB::table('notifications_user')->insert([
            'user_id' => $application->user_id,
            'job_notification_id' => $application->id,
            'message' => "{$companyName} vừa mở xem hồ sơ ứng tuyển của bạn cho vị trí: {$jobTitle}.",
            'type' => 'viewed',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
        } catch (\Throwable $e) {}
      }
    }
  }

  public function processApplication(Request $request)
  {
    $application = JobApplication::with(['job', 'user'])->find($request->id);

    if ($application) {
      if ($request->has('approval_status')) {
        $status = (string) $request->approval_status;
        $application->status = $status;

        // Tự động ghi nhận đã xem nếu chưa có
        if (empty($application->viewed_at)) {
          $application->viewed_at = now();
        }

        // Lưu thông tin hẹn lịch phỏng vấn sang bảng interviews khi trạng thái là Mời phỏng vấn (status = 2)
        if ($status === '2') {
          \App\Models\Interview::updateOrCreate(
            ['job_application_id' => $application->id],
            [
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
          $application->unsetRelation('interview');
        }

        $type = 'approved';
        $defaultMsg = 'Nhà tuyển dụng đã cập nhật trạng thái hồ sơ của bạn.';

        if ($status === '2') {
          $type = 'interview';
          $dateFormatted = !empty($request->interview_date) ? \Carbon\Carbon::parse($request->interview_date)->format('H:i d/m/Y') : '';
          $defaultMsg = "Bạn nhận được lời mời phỏng vấn" . ($dateFormatted ? " vào lúc {$dateFormatted}" : "") . "!";
        } elseif ($status === '3') {
          $type = 'hired';
          $defaultMsg = "Chúc mừng! Bạn đã trúng tuyển vị trí: " . ($application->job->title ?? '');
        } elseif ($status === '4') {
          $type = 'rejected';
          $defaultMsg = "Cảm ơn bạn đã ứng tuyển. Rất tiếc hiện tại hồ sơ chưa phù hợp với vị trí này.";
        }

        \DB::table('notifications_user')->insert([
          'user_id' => $application->user_id,
          'job_notification_id' => $application->id,
          'message' => !empty($request->message) ? trim($request->message) : $defaultMsg,
          'type' => $type,
          'created_at' => now(),
          'updated_at' => now(),
        ]);

        // Gửi Email thông báo tự động HTML chuẩn TopWork khi Mời phỏng vấn (2) hoặc Trúng tuyển (3)
        if (in_array($status, ['2', '3'], true) && !empty($application->user?->email)) {
          try {
            $companyName = $application->job?->company_name
              ?: ($application->employer?->company_name ?: ($application->employer?->fullname ?: 'Doanh nghiệp'));
            \Illuminate\Support\Facades\Mail::to($application->user->email)->send(
              new \App\Mail\ApplicationStatusMail([
                'status' => $status,
                'candidate_name' => $application->user->fullname ?: 'Ứng viên',
                'company_name' => $companyName,
                'job_title' => $application->job->title ?? 'Vị trí tuyển dụng',
                'interview_date' => !empty($request->interview_date) ? \Carbon\Carbon::parse($request->interview_date)->format('H:i d/m/Y') : '',
                'interview_type' => $request->interview_type ?: 'offline',
                'interview_location' => trim((string) $request->interview_location),
                'interview_contact' => trim((string) $request->interview_contact),
                'interview_notes' => trim((string) $request->interview_notes),
                'custom_message' => trim((string) $request->message),
                'action_url' => route('account.myJobApplication'),
              ])
            );
          } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Không gửi được email thông báo tuyển dụng: ' . $e->getMessage());
          }
        }
      }

      $application->save();

      return redirect(url()->previous())->with('toastr', ['success' => 'Cập nhật trạng thái và tiến trình hồ sơ thành công!']);
    } else {
      return redirect()->back()->with('toastr', ['error' => 'Có lỗi xảy ra, hãy thử lại!']);
    }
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
        'Vị trí ứng tuyển',
        'Điểm AI Match (%)',
        'Hình thức CV',
        'Ngày nộp',
        'Trạng thái hồ sơ',
        'Lịch hẹn phỏng vấn',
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

        fputcsv($file, [
          $idx + 1,
          $app->user->fullname ?? 'Ứng viên',
          $app->user->email ?? '',
          $app->user->mobile ?? 'Chưa cập nhật',
          strip_tags($job->title),
          $app->ai_match_score ? ($app->ai_match_score . '%') : 'Chưa tính',
          ($app->cv_type === 'online' || $app->resume_id) ? 'CV Online TopWork' : 'File tải lên',
          !empty($app->applied_date) ? \Carbon\Carbon::parse($app->applied_date)->format('d/m/Y H:i') : '',
          $statusText,
          $interviewText,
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