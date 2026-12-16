<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Careers;
use App\Models\JobType;
use App\Models\JobApplication;
use App\Models\Job;
use App\Models\SavedJob;
use App\Models\NotificationEmployer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Mail\ResetPasswordEmail;
use App\Notifications\NewJobNotification;
use App\Notifications\NewEmployerNotification;
use App\Services\GeminiService;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;


class AccountController extends Controller
{
  public function registration(Request $request)
  {
    if ($request->boolean('clear_google')) {
      session()->forget('google_employer_draft');
    }
    $googleDraft = session('google_employer_draft');
    return view('front.account.registration_2', [
      'googleDraft' => $googleDraft,
      'defaultRole' => $googleDraft ? 'employer' : ($request->input('role') ?: ''),
    ]);
  }

  public function employerRegistration(Request $request)
  {
    if ($request->boolean('clear_google')) {
      session()->forget('google_employer_draft');
    }
    return view('front.account.registration_2', [
      'defaultRole' => 'employer',
      'googleDraft' => session('google_employer_draft'),
    ]);
  }

  public function processRegistration(Request $request)
  {
    $role = $request->input('role', 'user');
    $googleDraft = session('google_employer_draft');
    $isGoogleEmployer = ($role === 'employer')
      && is_array($googleDraft)
      && !empty($googleDraft['email'])
      && strcasecmp(trim((string) $request->input('email')), trim((string) $googleDraft['email'])) === 0;
    $existingGoogleUserId = $isGoogleEmployer ? ($googleDraft['existing_user_id'] ?? null) : null;

    if ($role === 'employer') {
      $request->merge([
        'name' => preg_replace('/\s+/', ' ', trim($request->input('name', ''))),
        'company_name' => preg_replace('/\s+/', ' ', trim($request->input('company_name', ''))),
        'location_detail' => preg_replace('/\s+/', ' ', trim($request->input('location_detail', ''))),
        'tax_code' => preg_replace('/\s+/', '', trim($request->input('tax_code', ''))),
      ]);

      $messages = [
        'company_name.required' => 'Vui lòng nhập tên công ty / doanh nghiệp.',
        'company_name.min' => 'Tên công ty phải có ít nhất 3 ký tự.',
        'company_name.max' => 'Tên công ty không được vượt quá 150 ký tự.',
        'tax_code.required' => 'Vui lòng nhập mã số thuế của doanh nghiệp.',
        'tax_code.regex' => 'Mã số thuế không hợp lệ. Vui lòng nhập 10 số (ví dụ: 0101234567) hoặc 13 số (ví dụ: 0101234567-001).',
        'business_license_file.file' => 'Tệp giấy phép kinh doanh không hợp lệ.',
        'business_license_file.mimes' => 'Giấy phép kinh doanh phải là tệp ảnh (JPG, PNG, WebP) hoặc PDF.',
        'business_license_file.max' => 'Dung lượng tệp giấy phép kinh doanh tối đa 5MB.',
        'business_license_url.url' => 'Link ảnh giấy phép kinh doanh không hợp lệ.',
        'mobile.required' => 'Vui lòng nhập số điện thoại liên hệ.',
        'mobile.regex' => 'Số điện thoại không hợp lệ, vui lòng nhập đúng 10 chữ số.',
        'location_detail.required' => 'Vui lòng nhập địa chỉ trụ sở công ty.',
        'location_detail.min' => 'Địa chỉ phải có ít nhất 3 ký tự.',
        'name.required' => 'Trường họ và tên người đại diện không được để trống.',
        'name.min' => 'Họ và tên phải có ít nhất 2 ký tự.',
        'name.max' => 'Họ và tên không được vượt quá 100 ký tự.',
        'email.required' => 'Trường email không được để trống.',
        'email.email' => 'Email không hợp lệ.',
        'email.unique' => 'Email này đã được đăng ký, vui lòng dùng email khác.',
        'password.required' => 'Trường mật khẩu không được để trống.',
        'password.regex' => 'Mật khẩu phải chứa ít nhất 6 ký tự, có ít nhất 1 chữ cái in hoa, 1 số, và 1 ký tự đặc biệt.',
        'confirm_password.same' => 'Mật khẩu xác nhận không khớp.',
        'confirm_password.required' => 'Trường xác nhận mật khẩu không được để trống.',
      ];

      $emailRule = $existingGoogleUserId
        ? 'required|email|unique:users,email,' . (int) $existingGoogleUserId
        : 'required|email|unique:users,email';

      $rules = [
        'company_name' => 'required|min:3|max:150',
        'tax_code' => ['required', 'regex:/^[0-9]{10}(-?[0-9]{3})?$/'],
        'business_license_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
        'business_license_url' => 'nullable|url|max:255',
        'mobile' => ['required', 'regex:/^([0-9]{10})$/'],
        'location_detail' => 'required|min:3|max:255',
        'company_website' => 'nullable|max:255',
        'name' => 'required|min:2|max:100',
        'email' => $emailRule,
        'password' => $isGoogleEmployer
          ? ['nullable', 'regex:/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/']
          : ['required', 'regex:/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/'],
        'confirm_password' => $isGoogleEmployer
          ? 'nullable|same:password'
          : 'required|same:password',
      ];
    } else {
      $request->merge([
        'name' => preg_replace('/\s+/', ' ', trim($request->input('name', ''))),
      ]);

      $messages = [
        'name.required' => 'Trường họ và tên không được để trống.',
        'name.min' => 'Họ và tên phải chứa ít nhất 2 ký tự.',
        'name.max' => 'Họ và tên không được quá 60 ký tự.',
        'email.required' => 'Trường email không được để trống.',
        'email.email' => 'Email không hợp lệ.',
        'email.unique' => 'Email này đã được đăng ký.',
        'password.required' => 'Trường mật khẩu không được để trống.',
        'password.regex' => 'Mật khẩu phải chứa ít nhất 6 ký tự, có ít nhất 1 chữ cái in hoa, 1 số, và 1 ký tự đặc biệt.',
        'confirm_password.same' => 'Mật khẩu xác nhận không khớp.',
        'confirm_password.required' => 'Trường xác nhận mật khẩu không được để trống.',
      ];

      $rules = [
        'name' => 'required|min:2|max:60',
        'email' => 'required|email|unique:users,email',
        'password' => [
          'required',
          'regex:/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/'
        ],
        'confirm_password' => 'required|same:password',
      ];
    }

    $validator = Validator::make($request->all(), $rules, $messages);

    // Kiểm tra bắt buộc phải có ảnh Giấy phép kinh doanh (upload tệp hoặc nhập link ảnh)
    if ($role === 'employer') {
      if (!$request->hasFile('business_license_file') && empty($request->business_license_url)) {
        $validator->after(function ($val) {
          $val->errors()->add('business_license_file', 'Vui lòng tải lên tệp ảnh Giấy phép kinh doanh hoặc nhập link ảnh.');
        });
      }
    }

    if ($validator->passes()) {
      $user = $existingGoogleUserId ? User::find($existingGoogleUserId) : null;
      if (!$user) {
        $user = new User();
      }
      $user->fullname = $request->name;
      $user->email = $request->email;
      if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
      } elseif (empty($user->password)) {
        $user->password = Hash::make(Str::random(24));
      }
      $user->role = $role;

      if ($role === 'employer') {
        $user->mobile = trim($request->mobile);
        $user->location_detail = trim($request->location_detail);
        $user->status = 0; // 0 = Chờ duyệt
        $user->save();

        if ($isGoogleEmployer) {
          session()->forget('google_employer_draft');
        }

        // Xử lý tệp tải lên hoặc link ảnh Giấy phép kinh doanh
        $licensePath = null;
        if ($request->hasFile('business_license_file')) {
          $file = $request->file('business_license_file');
          $ext = strtolower($file->getClientOriginalExtension());
          $filename = 'license_emp_' . $user->id . '_' . time() . '.' . $ext;
          $destPath = public_path('uploads/business_licenses');
          if (!file_exists($destPath)) {
            mkdir($destPath, 0777, true);
          }
          $file->move($destPath, $filename);
          $licensePath = 'uploads/business_licenses/' . $filename;
        } elseif (!empty($request->business_license_url)) {
          $licensePath = trim($request->business_license_url);
        }

        // Lưu thông tin hồ sơ doanh nghiệp sang bảng `companies` (chuẩn 3NF)
        \App\Models\Company::updateOrCreate(
          ['user_id' => $user->id],
          [
            'company_name' => trim($request->company_name),
            'tax_code' => trim($request->tax_code),
            'business_license' => $licensePath,
            'company_website' => !empty($request->company_website) ? trim($request->company_website) : null,
          ]
        );
        $user->load('company');

        // Gửi thông báo cho toàn bộ Admin về NTD mới đăng ký
        try {
          $adminUsers = User::where('role', 'admin')->get();
          foreach ($adminUsers as $adminUser) {
            $adminUser->notify(new NewEmployerNotification($user));
            \App\Events\RealtimeNotification::push(
              (int) $adminUser->id,
              'Nhà tuyển dụng mới đăng ký',
              ($user->company_name ?: $user->fullname) . ' vừa đăng ký tài khoản chờ duyệt.',
              route('admin.employer'),
              'info'
            );
          }
        } catch (\Throwable $e) {
          Log::error('Lỗi gửi NewEmployerNotification cho Admin: ' . $e->getMessage());
        }

        session()->flash('warning', 'Đăng ký tài khoản Nhà tuyển dụng thành công! Tài khoản đang chờ Quản trị viên xem xét và phê duyệt trước khi có thể đăng nhập.');
        session()->flash('toastr', ['warning' => 'Tài khoản Nhà tuyển dụng đang chờ Quản trị viên xét duyệt!']);

        return response()->json([
          'status' => true,
          'is_employer' => true,
          'data' => [
            'company_name' => $user->company_name,
            'fullname' => $user->fullname,
            'email' => $user->email,
            'mobile' => $user->mobile,
            'tax_code' => $user->tax_code,
            'business_license' => $user->business_license,
            'location_detail' => $user->location_detail,
            'company_website' => $user->company_website,
          ],
          'message' => 'Đăng ký tài khoản Nhà tuyển dụng thành công! Tài khoản của bạn đang chờ Quản trị viên xem xét, phê duyệt trước khi có thể đăng nhập.',
          'errors' => []
        ]);
      } else {
        // Người tìm việc: kích hoạt ngay
        $user->status = 1;
        $user->save();

        session()->flash('toastr', ['success' => 'Đăng ký tài khoản thành công!']);

        return response()->json([
          'status' => true,
          'is_employer' => false,
          'message' => 'Đăng ký tài khoản thành công!',
          'errors' => []
        ]);
      }
    } else {
      return response()->json([
        'status' => false,
        'errors' => $validator->errors()
      ]);
    }
  }

  public function login()
  {
    return view('front.account.login_2');
  }

  public function authenticate(Request $request)
  {
    $messages = [
      'email.required' => 'Trường email không được để trống.',
      'email.email' => 'Email không hợp lệ.',
      'password.required' => 'Trường mật khẩu không được để trống.',
    ];

    $validator = Validator::make($request->all(), [
      'email' => 'required|email',
      'password' => 'required',
    ], $messages);

    if ($validator->passes()) {
      $user = User::where('email', $request->email)->first();

      if ($user && Hash::check($request->password, $user->password)) {
        // 1. Kiểm tra nếu là Nhà tuyển dụng và đang chờ duyệt (status = 0)
        if ($user->role === 'employer' && (int)$user->status === 0) {
          session()->flash('warning', 'Tài khoản Nhà tuyển dụng của bạn đang chờ Quản trị viên xem xét và phê duyệt. Vui lòng quay lại sau!');
          session()->flash('toastr', ['warning' => 'Tài khoản đang chờ Quản trị viên xem xét!']);
          return redirect()->route('account.login')->withInput($request->only('email'));
        }

        // 2. Kiểm tra nếu tài khoản bị khóa (status = 2 hoặc status = 0 với ứng viên)
        if ((int)$user->status === 2 || ($user->role !== 'employer' && (int)$user->status === 0)) {
          session()->flash('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ Quản trị viên để được hỗ trợ.');
          session()->flash('toastr', ['error' => 'Tài khoản của bạn đã bị khóa!']);
          return redirect()->route('account.login')->withInput($request->only('email'));
        }

        // 3. Đăng nhập thành công
        Auth::login($user, $request->has('remember'));

        if ($user->role === 'admin') {
          return redirect()->route('admin.home');
        } elseif ($user->role === 'employer') {
          session()->flash('toastr', ['success' => 'Chào mừng Quý doanh nghiệp trở lại Cổng Tuyển dụng TopWork!']);
          return redirect()->route('employer.dashboard');
        } else {
          session()->flash('toastr', ['success' => 'Chào mừng bạn đến với website tìm kiếm việc làm TopWork']);
          return redirect()->route('account.profile');
        }
      } else {
        session()->flash('error', 'Email hoặc mật khẩu không chính xác.');
        session()->flash('toastr', ['error' => 'Email hoặc mật khẩu không chính xác']);
        return redirect()->route('account.login')->withInput($request->only('email'));
      }
    } else {
      return redirect()->route('account.login')
        ->withErrors($validator)
        ->withInput($request->only('email'));
    }
  }

  public function profile()
  {

    $id = Auth::user()->id;

    $user = User::where('id', $id)->first();

    $careers = Careers::where('status', 1)->orderBy('name', 'ASC')->get();

    return view('front.account.profile', [
      'user' => $user,
      'provinces' => config('vietnam_provinces_34.provinces', []),
      'careers' => $careers,
    ]);
  }

  public function updateProfile(Request $request)
  {

    $id = Auth::user()->id;
    $currentEmail = Auth::user()->email;
    $currentMobile = Auth::user()->mobile;

    $request->merge([
      'name' => preg_replace('/\s+/', ' ', trim($request->input('name'))),
    ]);

    $rules = [
      'name' => 'required|min:5|max:18',
    ];


    if ($request->email !== $currentEmail) {
      $rules['email'] = 'required|email|unique:users,email,' . $id . ',id';
    } else {
      $rules['email'] = 'required|email';
    }

    if ($request->mobile !== $currentMobile) {
      $rules['mobile'] = 'nullable|numeric|unique:users,mobile,' . $id . ',id';
    } else {
      $rules['mobile'] = 'nullable|numeric';
    }

    $messages = [
      'name.required' => 'Trường họ và tên không được để trống.',
      'name.min' => 'Tên người dùng phải chứa ít nhất 5 ký tự.',
      'name.max' => 'Tên người dùng chỉ chứa tối đa 18 ký tự.',
      'email.required' => 'Trường email không được để trống.',
      'email.email' => 'Email phải đúng định dạng.',
      'email.unique' => 'Email này đã được sử dụng.',
      'mobile.unique' => 'Số điện thoại này đã được sử dụng.',
    ];

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->passes()) {
      $user = User::find($id);
      $user->fullname = $request->name;
      $user->email = $request->email;
      $user->mobile = $request->mobile;
      $user->save();

      session()->flash('toastr', ['success' => 'Cập nhật thành công']);

      return response()->json([
        'status' => true,
        'errors' => [],
      ]);
    } else {
      session()->flash('toastr', value: ['warning' => 'Cập nhật chưa được thay đổi !']);

      return response()->json([
        'status' => false,
        'errors' => $validator->errors(),
      ]);
    }
  }

  public function updateProfileCompany(Request $request)
  {
    $id = Auth::user()->id;

    $request->merge([
      'company_name' => preg_replace('/\s+/', ' ', trim($request->input('company_name', ''))),
    ]);

    $rules = [
      'company_name' => 'required|min:3|max:150',
      'tax_code' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]{10}(-?[0-9]{3})?$/'],
      'business_license_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
      'business_license_url' => 'nullable|url|max:255',
      'company_website' => 'nullable|max:255',
      'company_industry' => 'nullable|max:150',
      'company_size' => 'nullable|max:100',
      'company_facebook' => 'nullable|max:255',
      'company_cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
    ];

    $messages = [
      'company_name.required' => 'Trường tên công ty không được để trống.',
      'company_name.min' => 'Tên công ty phải chứa ít nhất 3 ký tự.',
      'company_name.max' => 'Tên công ty chỉ chứa tối đa 150 ký tự.',
      'tax_code.regex' => 'Mã số thuế không hợp lệ. Vui lòng nhập 10 số (ví dụ: 0101234567) hoặc 13 số.',
      'business_license_file.mimes' => 'Giấy phép kinh doanh phải là tệp ảnh (JPG, PNG, WebP) hoặc PDF.',
      'business_license_file.max' => 'Dung lượng tệp giấy phép kinh doanh tối đa 5MB.',
      'business_license_url.url' => 'Link ảnh giấy phép kinh doanh không hợp lệ.',
      'company_cover.image' => 'Ảnh bìa công ty phải là định dạng hình ảnh.',
      'company_cover.max' => 'Dung lượng ảnh bìa không được vượt quá 3MB.',
    ];

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->passes()) {
      $user = User::find($id);
      $user->province = $request->province_name ? $request->province_name : $user->province;
      $user->district = $request->district_name ? $request->district_name : $user->district;
      $user->wards = $request->ward_name ? $request->ward_name : $user->wards;
      $user->location_detail = $request->location_detail;
      $user->save();

      $companyData = [
        'company_name' => $request->company_name,
        'company_industry' => $request->company_industry,
        'company_size' => $request->company_size,
        'company_description' => $request->company_description,
        'company_facebook' => $request->company_facebook,
        'company_website' => $request->company_website,
      ];

      if ($request->has('tax_code')) {
        $companyData['tax_code'] = $request->tax_code ? preg_replace('/\s+/', '', trim($request->tax_code)) : null;
      }

      if ($request->hasFile('business_license_file')) {
        $licFile = $request->file('business_license_file');
        $licExt = strtolower($licFile->getClientOriginalExtension());
        $licFilename = 'license_emp_' . $id . '_' . time() . '.' . $licExt;
        $licPath = public_path('uploads/business_licenses');
        if (!file_exists($licPath)) {
          mkdir($licPath, 0777, true);
        }
        $licFile->move($licPath, $licFilename);
        $companyData['business_license'] = 'uploads/business_licenses/' . $licFilename;
      } elseif ($request->filled('business_license_url')) {
        $companyData['business_license'] = trim($request->business_license_url);
      }

      if ($request->hasFile('company_cover')) {
        $file = $request->file('company_cover');
        $ext = $file->getClientOriginalExtension();
        $filename = 'company_cover_' . $id . '_' . time() . '.' . $ext;
        $destPath = public_path('assets/user/images/covers');
        if (!file_exists($destPath)) {
          mkdir($destPath, 0777, true);
        }
        $file->move($destPath, $filename);
        $companyData['company_cover'] = $filename;
      }

      \App\Models\Company::updateOrCreate(
        ['user_id' => $user->id],
        $companyData
      );

      session()->flash('toastr', ['success' => 'Cập nhật thông tin công ty thành công']);

      return response()->json([
        'status' => true,
        'errors' => [],
      ]);
    } else {
      session()->flash('toastr', ['warning' => 'Cập nhật chưa được thay đổi !']);

      return response()->json([
        'status' => false,
        'errors' => $validator->errors(),
      ]);
    }
  }

  public function logout()
  {
    Auth::logout();
    return redirect()->route('account.login');
  }

  public function updateProfilePicture(Request $request)
  {

    $id = Auth::user()->id;

    $messages = [
      'image.required' => 'Vui lòng chọn ảnh để tải lên.',
      'image.image' => 'Định dạng tệp phải là một hình ảnh (jpeg, png, bmp, gif, hoặc svg).',
    ];

    $validator = Validator::make($request->all(), [
      'image' => 'required|image',
    ], $messages);


    if ($validator->passes()) {

      $image = $request->image;
      $ext = $image->getClientOriginalExtension();
      $imageName = $id . '-' . time() . '.' . $ext;

      $profilePicturePath = public_path('/assets/user/profile_picture/');
      $thumbPath = public_path('/assets/user/profile_picture/thumb/');

      $image->move($profilePicturePath, $imageName);

      $sourcePath = public_path('/assets/user/profile_picture/' . $imageName);

      try {
        if (class_exists(ImageManager::class) && extension_loaded('gd')) {
          $manager = new ImageManager(Driver::class);
          $img = $manager->read($sourcePath);
          $img->cover(150, 150);
          $img->toPng()->save($thumbPath . $imageName);
        } else {
          File::copy($sourcePath, $thumbPath . $imageName);
        }
      } catch (\Throwable $e) {
        Log::error('Error generating thumbnail: ' . $e->getMessage());
        File::copy($sourcePath, $thumbPath . $imageName);
      }

      // Delete Old Profile Pic
      if (!empty(Auth::user()->image)) {
        File::delete(public_path('/assets/user/profile_picture/thumb/' . Auth::user()->image));
        File::delete(public_path('/assets/user/profile_picture/' . Auth::user()->image));
      }

      User::where('id', $id)->update(['image' => $imageName]);

      session()->flash('toastr', ['success' => 'Đăng ảnh đại diện thành công']);

      return response()->json([
        'status' => true,
        'errors' => [],
      ]);
    } else {
      return response()->json([
        'status' => false,
        'errors' => $validator->errors(),
      ]);
    }
  }

  public function createJob()
  {

    $careers = Careers::orderby('name', 'ASC')->where('status', 1)->get();

    $jobtype = JobType::orderby('name', 'ASC')->where('status', 1)->get();

    $user = Auth::user();
    $activePlan = \App\Models\EmployerOrder::activePlanFor($user->id);

    return view('front.account.job.create', [
      'careers' => $careers,
      'jobtypes' => $jobtype,
      'user' => $user,
      'provinces' => config('vietnam_provinces_34.provinces', []),
      'activePlan' => $activePlan,
    ]);
  }

  /**
   * Tạo mô tả công việc (JD) tự động bằng AI (Google Gemini + Fallback Engine)
   */
  public function generateAiJd(Request $request, GeminiService $gemini)
  {
    $title = trim($request->input('title', ''));
    if (empty($title)) {
      return response()->json([
        'status' => false,
        'message' => 'Vui lòng nhập "Tiêu đề công việc" trước để AI có thể soạn thảo JD chính xác!'
      ], 422);
    }

    $skills = trim($request->input('skills', ''));
    $level = trim($request->input('level', 'Nhân viên'));
    $careerId = $request->input('category_id') ?? $request->input('category');
    $careerName = '';
    if (!empty($careerId)) {
      $career = Careers::find($careerId);
      if ($career) {
        $careerName = $career->name;
      }
    }

    $jdData = $gemini->generateStructuredJobDescription($title, $skills, $level, $careerName);

    return response()->json([
      'status' => true,
      'message' => 'Đã tạo bản mô tả công việc bằng AI thành công!',
      'data' => $jdData
    ]);
  }

  public function saveJob(Request $request)
  {

    $rules = [
      'title' => 'required|min:5|max:200',
      'category' => 'required',
      'department' => 'nullable|string|max:120',
      'jobType' => 'required',
      'vacancy' => 'required|integer',
      'level' => 'required|max:100',
      'company_name' => 'required|min:3|max:150',
      'expiration_date' => 'nullable|date|after:today',
    ];

    $messages = [
      'title.required' => 'Tiêu đề không được bỏ trống.',
      'title.min' => 'Tiêu đề phải có ít nhất 5 ký tự.',
      'title.max' => 'Tiêu đề không được dài hơn 200 ký tự.',
      'category.required' => 'Ngành nghề không được bỏ trống.',
      'jobType.required' => 'Hình thức làm việc không được bỏ trống.',
      'vacancy.required' => 'Số lượng tuyển không được bỏ trống.',
      'vacancy.integer' => 'Số lượng tuyển phải là một số nguyên.',
      'level.required' => 'Vị trí cần tuyển không được để trống.',
      'level.max' => 'Vị trí cần tuyển không được dài hơn 100 ký tự.',
      'company_name.required' => 'Tên công ty không được để trống.',
      'company_name.min' => 'Tên công ty phải có ít nhất 3 ký tự.',
      'company_name.max' => 'Tên công ty không được dài hơn 150 ký tự.',
      'expiration_date.after' => 'Ngày hết hạn phải là một ngày sau hôm nay.',
    ];

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->passes()) {
      $activePlan = \App\Models\EmployerOrder::activePlanFor(Auth::id());
      if (!$activePlan['can_post_more']) {
        return response()->json([
          'status' => false,
          'quota_exceeded' => true,
          'message' => 'Bạn đã đạt giới hạn ' . $activePlan['job_limit'] . ' tin của ' . $activePlan['name'] . '. Vui lòng nâng cấp gói Pro/VIP tại mục Gói dịch vụ để đăng thêm tin!',
          'errors' => [],
        ]);
      }

      $job = new Job();
      $job->title = $request->title;
      $job->career_id   = $request->category;
      $job->department  = $request->filled('department') ? trim($request->department) : null;
      $job->job_type_id  = $request->jobType;
      $job->user_id = Auth::user()->id;
      $job->vacancy = $request->vacancy;
      $job->salary = !empty($request->salary) ? trim($request->salary) : 'Thỏa thuận';
      $job->job_level = $request->level;
      $job->description = $request->description;
      $job->benefits = $request->benefits;
      $job->responsibility = $request->responsibility;
      $job->qualifications = $request->qualifications;
      
      $keywords = $request->keywords;
      if (!empty($keywords)) {
        if (is_string($keywords) && Str::startsWith(trim($keywords), '[') && Str::endsWith(trim($keywords), ']')) {
          $decoded = json_decode($keywords, true);
          if (is_array($decoded)) {
            $keywords = implode(', ', array_map('trim', $decoded));
          }
        }
        $keywords = trim($keywords, " \t\n\r\0\x0B[]\"'");
        $parts = array_filter(array_map('trim', explode(',', $keywords)));
        $job->keywords = implode(', ', $parts);
      } else {
        $job->keywords = '';
      }
      $job->experience = $request->experience ?? 'Không yêu cầu';
      $job->company_name = $request->company_name;
      $job->province = $request->province_name;
      $job->district = $request->district_name;
      $job->wards = $request->ward_name;
      $job->location_detail = $request->location_detail;
      $job->company_website = $request->company_website;
      $job->expiration_date = $request->expiration_date ? $request->expiration_date : null;
      $job->allow_no_cv = $request->boolean('allow_no_cv');
      $job->isFeatured = ($activePlan['allow_featured'] && $request->boolean('isFeatured')) ? 1 : 0;
      $job->status = "0";
      $job->save();

      // Gửi thông báo cho Admin khi có việc làm mới cần duyệt
      try {
        $adminUsers = User::where('role', 'admin')->get();
        foreach ($adminUsers as $adminUser) {
          $adminUser->notify(new NewJobNotification($job));
          \App\Events\RealtimeNotification::push(
            (int) $adminUser->id,
            'Tin tuyển dụng mới chờ duyệt',
            ($job->company_name ?: 'Doanh nghiệp') . ' vừa đăng tin: ' . $job->title,
            route('admin.job'),
            'info'
          );
        }
      } catch (\Throwable $e) {
        Log::error('Lỗi gửi NewJobNotification cho Admin: ' . $e->getMessage());
      }

      session()->flash('toastr', ['success' => 'Thêm việc làm thành công']);

      return response()->json([
        'status' => true,
        'errors' => [],
      ]);
    } else {
      return response()->json([
        'status' => false,
        'errors' => $validator->errors(),
      ]);
    }
  }

  public function myJobs(Request $request)
  {
    $empId = Auth::user()->id;

    $allEmpJobs = Job::where('user_id', $empId)->with('career')->get();
    $departments = $allEmpJobs->pluck('department')
      ->filter(fn($d) => !empty(trim((string) $d)))
      ->map(fn($d) => trim((string) $d))
      ->countBy()
      ->sortKeys();

    $employerCareers = $allEmpJobs->filter(fn($j) => $j->career !== null)
      ->groupBy('career_id')
      ->map(fn($grp) => [
        'id' => $grp->first()->career_id,
        'name' => $grp->first()->career->name,
        'count' => $grp->count(),
      ])
      ->sortBy('name')
      ->values();

    $baseQuery = Job::where('user_id', $empId);
    if ($request->filled('department')) {
      $baseQuery->where('department', trim($request->department));
    }
    if ($request->filled('career_id')) {
      $baseQuery->where('career_id', (int) $request->career_id);
    }
    if ($request->filled('keyword')) {
      $baseQuery->where('title', 'like', '%' . trim($request->keyword) . '%');
    }

    $tabCounts = [
      'all' => (clone $baseQuery)->count(),
      'active' => (clone $baseQuery)->where('status', 1)->count(),
      'pending' => (clone $baseQuery)->where('status', 0)->count(),
      'closed' => (clone $baseQuery)->whereIn('status', [2, 3])->count(),
    ];

    $jobQuery = (clone $baseQuery)
      ->with(['jobType', 'career', 'applications'])
      ->orderBy('created_at', 'DESC');

    $statusFilter = $request->input('status', 'all');
    if ($statusFilter === 'active') {
      $jobQuery->where('status', 1);
    } elseif ($statusFilter === 'pending') {
      $jobQuery->where('status', 0);
    } elseif ($statusFilter === 'closed') {
      $jobQuery->whereIn('status', [2, 3]);
    }

    $jobs = $jobQuery->paginate(10)->withQueryString();

    foreach ($jobs as $job) {
      $hiredCount = $job->applications->where('status', '3')->count();
      $isExpired = !empty($job->expiration_date) && \Carbon\Carbon::parse($job->expiration_date)->endOfDay()->isPast();
      if ($job->vacancy > 0 && $hiredCount >= $job->vacancy && $job->status == 1) {
        $job->status = 3;
        $job->save();
      } elseif ($job->status == 3 && $job->vacancy > $hiredCount && !$isExpired) {
        $job->status = 1;
        $job->save();
      }
    }

    return view('front.account.job.my-jobs', [
      'jobs' => $jobs,
      'tabCounts' => $tabCounts,
      'statusFilter' => $statusFilter,
      'departments' => $departments,
      'employerCareers' => $employerCareers,
      'activePlan' => \App\Models\EmployerOrder::activePlanFor($empId),
    ]);
  }

  public function editJob(Request $request, $id)
  {

    $careers = Careers::orderby('name', 'ASC')->where('status', 1)->get();
    $jobtype = JobType::orderby('name', 'ASC')->where('status', 1)->get();

    $job = Job::where([
      'user_id' => Auth::user()->id,
      'id' => $id,
    ])->first();

    if ($job == null) {
      return view('errors.404');
    }

    return view('front.account.job.edit', [
      'careers' => $careers,
      'jobtypes' => $jobtype,
      'job' => $job,
      'provinces' => config('vietnam_provinces_34.provinces', []),
      'activePlan' => \App\Models\EmployerOrder::activePlanFor(Auth::id()),
    ]);
  }

  public function updateJob(Request $request, $id)
  {

    $rules = [
      'title' => 'required|min:5|max:200',
      'category' => 'required',
      'department' => 'nullable|string|max:120',
      'jobType' => 'required',
      'vacancy' => 'required|integer',
      'level' => 'required|max:100',
      'company_name' => 'required|min:3|max:150',
      'expiration_date' => 'nullable|date|after:today',
    ];

    $messages = [
      'title.required' => 'Tiêu đề không được bỏ trống.',
      'title.min' => 'Tiêu đề phải có ít nhất 5 ký tự.',
      'title.max' => 'Tiêu đề không được dài hơn 200 ký tự.',
      'category.required' => 'Ngành nghề không được bỏ trống.',
      'jobType.required' => 'Hình thức làm việc không được bỏ trống.',
      'vacancy.required' => 'Số lượng tuyển không được bỏ trống.',
      'vacancy.integer' => 'Số lượng tuyển phải là một số nguyên.',
      'level.required' => 'Vị trí cần tuyển không được để trống.',
      'level.max' => 'Vị trí cần tuyển không được dài hơn 100 ký tự.',
      'company_name.required' => 'Tên công ty không được để trống.',
      'company_name.min' => 'Tên công ty phải có ít nhất 3 ký tự.',
      'company_name.max' => 'Tên công ty không được dài hơn 150 ký tự.',
      'expiration_date.after' => 'Ngày hết hạn phải là một ngày sau hôm nay.',
    ];

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->passes()) {

      $job = Job::where('id', $id)->where('user_id', Auth::id())->first();
      if (!$job) {
        return response()->json([
          'status' => false,
          'errors' => ['title' => 'Bạn không có quyền chỉnh sửa công việc này hoặc công việc không tồn tại.'],
        ]);
      }
      $job->title = $request->title;
      $job->career_id  = $request->category;
      $job->department = $request->filled('department') ? trim($request->department) : null;
      $job->job_type_id  = $request->jobType;
      $job->user_id = Auth::user()->id;
      $job->vacancy = $request->vacancy;
      $job->salary = !empty($request->salary) ? trim($request->salary) : 'Thỏa thuận';
      $levelsArray = explode(',', $request->level);
      $job->job_level = implode(', ', array_map('trim', $levelsArray));
      $job->description = $request->description;
      $job->benefits = $request->benefits;
      $job->responsibility = $request->responsibility;
      $job->qualifications = $request->qualifications;
      $keywords = $request->keywords;
      if (!empty($keywords)) {
        if (is_string($keywords) && Str::startsWith(trim($keywords), '[') && Str::endsWith(trim($keywords), ']')) {
          $decoded = json_decode($keywords, true);
          if (is_array($decoded)) {
            $keywords = implode(', ', array_map('trim', $decoded));
          }
        }
        $keywords = trim($keywords, " \t\n\r\0\x0B[]\"'");
        $parts = array_filter(array_map('trim', explode(',', $keywords)));
        $job->keywords = implode(', ', $parts);
      } else {
        $job->keywords = '';
      }
      $job->experience = $request->experience ?? 'Không yêu cầu';
      $job->company_name = $request->company_name;
      $job->province = $request->province_name ? $request->province_name : $job->province;
      $job->district = $request->district_name ? $request->district_name : $job->district;
      $job->wards = $request->ward_name ? $request->ward_name : $job->wards;
      $job->location_detail = $request->location_detail;
      $job->company_website = $request->company_website;
      $job->expiration_date = $request->expiration_date ? $request->expiration_date : null;
      $job->allow_no_cv = $request->boolean('allow_no_cv');
      $activePlan = \App\Models\EmployerOrder::activePlanFor(Auth::id());
      if ($activePlan['allow_featured']) {
        $job->isFeatured = $request->boolean('isFeatured') ? 1 : 0;
      }

      // Đồng bộ trạng thái Đủ chỉ tiêu <-> Đang hiển thị khi NTD thay đổi Số lượng cần tuyển
      $hiredCount = JobApplication::where('job_id', $job->id)->where('status', '3')->count();
      $isExpired = !empty($job->expiration_date) && \Carbon\Carbon::parse($job->expiration_date)->endOfDay()->isPast();
      if ((int) $job->status === 3 && (int) $job->vacancy > $hiredCount && !$isExpired) {
        $job->status = 1; // Đã tăng chỉ tiêu lớn hơn số người trúng tuyển -> tự động mở lại tin
      } elseif ((int) $job->status === 1 && (int) $job->vacancy > 0 && $hiredCount >= (int) $job->vacancy) {
        $job->status = 3; // Đã đủ chỉ tiêu -> tự động đóng tin
      }

      $job->save();


      session()->flash('toastr', ['success' => 'Việc làm đã được lưu']);

      return response()->json([
        'status' => true,
        'errors' => [],
      ]);
    } else {
       session()->flash('toastr', ['error' => 'Cập nhật không thành công']);
      return response()->json([
        'status' => false,
        'errors' => $validator->errors(),
      ]);
     
    }
  }

  public function deleteJob(Request $request)
  {
    $job = Job::where([
      'user_id' => Auth::user()->id,
      'id' => $request->id,
    ])->first();

    if ($job == null) {
      return redirect()->route('account.myJobs')->with('toastr', ['error' => 'Không tìm thấy công việc']);
    }

    JobApplication::where('job_id', $job->id)->delete();

    $job->delete();

    return redirect()->route('account.myJobs')->with('toastr', ['success' => 'Xoá việc làm thành công']);
  }

  public function myJobApplication(Request $request)
  {
    $jobApplicationsQuery = JobApplication::where('user_id', Auth::user()->id)
      ->with(['job', 'job.jobType', 'job.applications'])
      ->orderBy('created_at', 'DESC');

    if (!empty($request->keyword)) {
      $jobApplicationsQuery->whereHas('job', function ($query) use ($request) {
        $query->where('title', 'like', '%' . $request->keyword . '%');
      });
    }

    $jobApplications = $jobApplicationsQuery->paginate(10);

    foreach ($jobApplications as $jobApplication) {
      $job = $jobApplication->job;
      if ($job && $job->vacancy > 0 && $job->status == 1 && $job->applications->where('status', '3')->count() >= $job->vacancy) {
        $job->status = 3;
        $job->save();
      }
    }

    return view('front.account.job.my-job-application', [
      'jobApplications' => $jobApplications
    ]);
  }

  public function removeJobs(Request $request)
  {
    $jobApplication = JobApplication::where([
      'id' => $request->id,
      'user_id' => Auth::user()->id
    ])->first();

    if ($jobApplication == null) {
      return redirect()->route('account.myJobApplication')->with('toastr', ['error' => 'Không tìm thấy công việc']);
    }

    $jobApplication->delete();

    DB::table('notifications_employer')->insert([
      'employer_id' => $jobApplication->employer_id,
      'job_notification_id' => $jobApplication->job_id,
      'user_id' => Auth::user()->id,
      'type' => 'canceled',
      'created_at' => now(),
      'updated_at' => now(),
    ]);

    return redirect()->route('account.myJobApplication')->with('toastr', ['success' => 'Huỷ ứng tuyển công việc thành công']);
  }

  public function savedJobs(Request $request)
  {

    $savedJobsQuery = SavedJob::where('user_id', Auth::user()->id)
      ->with(['job', 'job.jobType', 'job.applications'])
      ->orderBy('created_at', 'DESC');

    if (!empty($request->keyword)) {
      $savedJobsQuery->whereHas('job', function ($query) use ($request) {
        $query->where('title', 'like', '%' . $request->keyword . '%');
      });
    }

    $savedJobs = $savedJobsQuery->paginate(8);

    return view('front.account.job.saved-jobs', [
      'savedJobs' => $savedJobs,
    ]);
  }

  public function removeSavedJob(Request $request)
  {
    $savedJob = SavedJob::where(
      [
        'id' => $request->id,
        'user_id' => Auth::user()->id
      ]
    )->first();
    if ($savedJob == null) {
      return redirect()->route('account.savedJobs')->with('toastr', ['error' => 'Không tìm thấy công việc']);
    }

    $savedJob->delete();
    return redirect()->route('account.savedJobs')->with('toastr', ['success' => 'Huỷ yêu thích công việc thành công']);
  }

  public function updatePassword(Request $request)
  {
    $rules = [
      'old_password' => 'required',
      'new_password' => [
        'required',
        'regex:/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/'
      ],
      'confirm_password' => 'required|same:new_password',
    ];

    $messages = [
      'old_password.required' => 'Bạn chưa nhập mật khẩu cũ.',
      'new_password.required' => 'Bạn chưa nhập mật khẩu mới.',
      'new_password.regex' => 'Mật khẩu phải tối thiểu 6 ký tự và chứa ít nhất 1 chữ cái in hoa, 1 số, và 1 ký tự đặc biệt.',
      'confirm_password.required' => 'Bạn chưa nhập lại mật khẩu mới.',
      'confirm_password.same' => 'Mật khẩu xác nhận không khớp với mật khẩu mới.',
    ];


    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->fails()) {
      return response()->json([
        'status' => false,
        'errors' => $validator->errors(),
      ]);
    }

    if (Hash::check($request->old_password, Auth::user()->password) == false) {
      session()->flash('toastr', ['error' => 'Mật khẩu cũ không chính xác.']);
      return response()->json([
        'status' => true,
      ]);
    }

    $user = User::find(Auth::user()->id);
    $user->password = Hash::make($request->new_password);
    $user->save();

    session()->flash('toastr', ['success' => 'Đổi mật khẩu thành công.']);
    return response()->json([
      'status' => true,
    ]);
  }

  public function forgotPassword()
  {
    return view('front.account.forgot-pass');
  }

  public function processForgotPassword(Request $request)
  {
    $messages = [
      'email.required' => 'Trường email không được để trống.',
      'email.email' => 'Email không hợp lệ.',
      'email.exists' => 'Email không tồn tại.',
    ];

    $validator = Validator::make($request->all(), [
      'email' => 'required|email|exists:users,email',
    ], $messages);

    if ($validator->fails()) {
      return redirect()->route('account.forgotPassword')->withInput()->withErrors($validator);
    }

    $token = Str::random(60);

    \DB::table('password_reset_tokens')->where('email', $request->email)->delete();

    \DB::table('password_reset_tokens')->insert([
      'email' => $request->email,
      'token' => $token,
      'created_at' => now(),
    ]);

    $user = User::where('email', $request->email)->first();
    $mailData = [
      'token' => $token,
      'user' => $user,
      'subject' => 'Bạn đã gửi yêu cầu lấy lại mật khẩu.',
    ];
    Mail::to($request->email)->send(new ResetPasswordEmail($mailData));

    return redirect()->route('account.forgotPassword')->with('success', 'Yêu cầu lấy lại mật khẩu đã được gửi đến email của bạn.');
  }

  public function resetPassword($tokenString)
  {
    $token = \DB::table('password_reset_tokens')->where('token', $tokenString)->first();

    if ($token == null) {
      return redirect()->route('account.forgotPassword')->with('error', 'Có lỗi đã xảy ra! Vui lòng kiểm tra lại.');
    }

    return view('front.account.reset-password', [
      'tokenString' => $tokenString,
    ]);
  }

  public function processResetPassword(Request $request)
  {

    $token = \DB::table('password_reset_tokens')->where('token', $request->token)->first();

    if ($token == null) {
      return redirect()->route('account.forgotPassword')->with('error', 'Có lỗi đã xảy ra! Vui lòng kiểm tra lại.');
    }

    $rules = [
      'new_password' => [
        'required',
        'regex:/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/'
      ],
      'confirm_password' => 'required|same:new_password',
    ];

    $messages = [
      'new_password.required' => 'Bạn chưa nhập mật khẩu mới.',
      'new_password.regex' => 'Mật khẩu phải tối thiểu 6 ký tự và chứa ít nhất 1 chữ cái in hoa, 1 số, và 1 ký tự đặc biệt.',
      'confirm_password.required' => 'Bạn chưa nhập lại mật khẩu mới.',
      'confirm_password.same' => 'Mật khẩu xác nhận không khớp với mật khẩu mới.',
    ];


    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->fails()) {
      return redirect()->route('account.resetPassword', $request->token)->withErrors($validator);
    }

    User::where('email', $token->email)->update([
      'password' => Hash::make($request->new_password)
    ]);

    return redirect()->route('account.login')->with('success', 'Cập nhật mật khẩu thành công.');
  }

  public function notification(Request $request)
  {
    DB::table('notifications_user')
      ->where('user_id', auth()->id())
      ->where('is_read', false)
      ->update(['is_read' => true]);

    DB::table('notifications')
      ->where('notifiable_type', User::class)
      ->where('notifiable_id', auth()->id())
      ->whereNull('read_at')
      ->update(['read_at' => now()]);

    \App\Models\JobInvitation::where('candidate_id', auth()->id())
      ->whereNull('read_at')
      ->update(['read_at' => now()]);

    $systemRows = DB::table('notifications')
      ->where('notifiable_type', User::class)
      ->where('notifiable_id', auth()->id())
      ->whereIn('type', ['profile_view', 'job_invitation', 'new_company_job'])
      ->get()
      ->map(function ($row) {
        $row->stream = 'system';
        $row->sort_ts = $row->created_at ? \Carbon\Carbon::parse($row->created_at)->timestamp : 0;
        return $row;
      });

    $appRows = DB::table('notifications_user')
      ->join('job_applications', 'notifications_user.job_notification_id', '=', 'job_applications.id')
      ->join('jobs', 'job_applications.job_id', '=', 'jobs.id')
      ->join('users as employer', 'jobs.user_id', '=', 'employer.id')
      ->leftJoin('companies as employer_company', 'employer.id', '=', 'employer_company.user_id')
      ->where('notifications_user.user_id', auth()->id())
      ->select(
        'notifications_user.*',
        'employer.fullname as employer_name',
        'employer_company.company_name as employer_company_name',
        'employer.image as employer_image',
        'jobs.title as job_title'
      )
      ->get()
      ->map(function ($row) {
        $row->stream = 'application';
        $row->sort_ts = $row->created_at ? \Carbon\Carbon::parse($row->created_at)->timestamp : 0;
        return $row;
      });

    // Gộp chung tất cả thông báo và sắp xếp mới nhất lên trên cùng tuyệt đối
    $allMerged = $systemRows->concat($appRows)->sortByDesc('sort_ts')->values();

    $perPage = 10;
    $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
    $pagedItems = $allMerged->slice(($currentPage - 1) * $perPage, $perPage)->values();

    $mergedNotifications = new \Illuminate\Pagination\LengthAwarePaginator(
      $pagedItems,
      $allMerged->count(),
      $perPage,
      $currentPage,
      ['path' => $request->url(), 'query' => $request->query()]
    );

    return view('front.account.notification', [
      'mergedNotifications' => $mergedNotifications,
    ]);
  }

  public function notificationEmployer()
  {
    NotificationEmployer::where('employer_id', auth()->id())
      ->where('is_read', false)
      ->update(['is_read' => true]);

    $notifications_employer = NotificationEmployer::with(['users', 'jobs'])
      ->where('employer_id', auth()->id())
      ->orderBy('created_at', 'desc')
      ->orderBy('id', 'desc')
      ->paginate(9);

    return view('front.account.notificationEmployer', compact('notifications_employer'));
  }
}