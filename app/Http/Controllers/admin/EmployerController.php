<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class EmployerController extends Controller
{
  public function getEmployer(Request $request)
  {
    $employers = User::where('role', 'employer')->with('company');
    if (!empty($request->keyword)) {
      $kw = trim($request->keyword);
      $employers = $employers->where(function ($q) use ($kw) {
        $q->where('fullname', 'like', '%' . $kw . '%')
          ->orWhereHas('company', function ($cq) use ($kw) {
            $cq->where('company_name', 'like', '%' . $kw . '%')
              ->orWhere('tax_code', 'like', '%' . $kw . '%');
          })
          ->orWhere('email', 'like', '%' . $kw . '%')
          ->orWhere('mobile', 'like', '%' . $kw . '%')
          ->orWhere('location_detail', 'like', '%' . $kw . '%');
      });
    }
    if (!empty($request->date)) {
      $employers = $employers->whereDate('created_at', $request->date);
    }
    if ($request->has('status') && $request->status !== '' && $request->status !== 'all') {
      $employers = $employers->where('status', $request->status);
    }
    $employers = $employers->latest()->paginate(7)->withQueryString();

    $pendingCount = User::where('role', 'employer')->where('status', 0)->count();
    $activeCount = User::where('role', 'employer')->where('status', 1)->count();
    $lockedCount = User::where('role', 'employer')->where('status', 2)->count();
    $allCount = User::where('role', 'employer')->count();

    return view('admin.employer.list', compact('employers', 'pendingCount', 'activeCount', 'lockedCount', 'allCount'));
  }

  public function storeEmployer(Request $request)
  {
    $validator = Validator::make(
      $request->all(),
      [
        'company_name' => 'required|min:2|max:200',
        'fullname' => 'required|min:2|max:200',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|max:100',
        'mobile' => ['nullable', 'regex:/^([0-9]{10})$/', 'starts_with:0'],
        'tax_code' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]{10}(-?[0-9]{3})?$/'],
        'location_detail' => 'nullable|max:255',
        'company_website' => 'nullable|max:255',
        'business_license_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
        'status' => 'required|in:0,1,2',
      ],
      [
        'company_name.required' => 'Vui lòng nhập tên công ty / doanh nghiệp.',
        'fullname.required' => 'Vui lòng nhập họ tên người đại diện.',
        'email.required' => 'Vui lòng nhập địa chỉ email.',
        'email.email' => 'Địa chỉ email không hợp lệ.',
        'email.unique' => 'Email này đã tồn tại trên hệ thống.',
        'password.required' => 'Vui lòng nhập mật khẩu.',
        'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
        'mobile.regex' => 'Số điện thoại phải gồm đúng 10 chữ số.',
        'mobile.starts_with' => 'Số điện thoại phải bắt đầu bằng số 0.',
        'tax_code.regex' => 'Mã số thuế không đúng định dạng (10 hoặc 13 chữ số).',
        'business_license_file.mimes' => 'Giấy phép kinh doanh phải là ảnh (JPG, PNG, WebP) hoặc PDF.',
        'business_license_file.max' => 'Dung lượng tệp giấy phép kinh doanh tối đa 5MB.',
      ]
    );

    if ($validator->fails()) {
      return redirect()->back()->withErrors($validator, 'createEmployer')->withInput();
    }

    DB::transaction(function () use ($request) {
      $user = new User();
      $user->fullname = trim($request->fullname);
      $user->email = trim($request->email);
      $user->password = Hash::make($request->password);
      $user->mobile = $request->mobile ? trim($request->mobile) : null;
      $user->location_detail = $request->location_detail ? trim($request->location_detail) : null;
      $user->role = 'employer';
      $user->status = (int) $request->status;
      $user->save();

      $company = new Company();
      $company->user_id = $user->id;
      $company->company_name = trim($request->company_name);
      $company->company_website = $request->company_website ? trim($request->company_website) : null;
      $company->tax_code = $request->filled('tax_code') ? preg_replace('/\s+/', '', trim($request->tax_code)) : null;

      if ($request->hasFile('business_license_file')) {
        $licFile = $request->file('business_license_file');
        $licExt = strtolower($licFile->getClientOriginalExtension());
        $licFilename = 'license_emp_' . $user->id . '_' . time() . '.' . $licExt;
        $licPath = public_path('uploads/business_licenses');
        if (!file_exists($licPath)) {
          mkdir($licPath, 0777, true);
        }
        $licFile->move($licPath, $licFilename);
        $company->business_license = 'uploads/business_licenses/' . $licFilename;
      }

      $company->save();
    });

    toastr()->success('Thêm tài khoản Nhà tuyển dụng mới thành công!', ' ');
    return redirect()->route('admin.employer');
  }
  public function editEmployer($id)
  {
    if (!ctype_digit($id)) {
      return view("errors.404");
    }
    $employers = User::where('role', 'employer')->with('company')->orderBy('updated_at', 'DESC')->paginate(5);
    $employer = User::where('role', 'employer')->with('company')->findOrFail($id);

    // Tự động đánh dấu đã đọc thông báo của NTD này
    if (auth()->check()) {
      try {
        auth()->user()->unreadNotifications
          ->filter(fn($n) => isset($n->data['employer_id']) && $n->data['employer_id'] == $id)
          ->markAsRead();
      } catch (\Throwable $e) {
        // bỏ qua nếu lỗi
      }
    }

    return view('admin.employer.edit', compact('employers', 'employer'));
  }

  public function approveEmployer($id)
  {
    if (!ctype_digit($id)) {
      return view("errors.404");
    }
    $employer = User::where('role', 'employer')->findOrFail($id);
    $employer->status = 1;
    $employer->save();

    if (auth()->check()) {
      try {
        auth()->user()->unreadNotifications
          ->filter(fn($n) => isset($n->data['employer_id']) && $n->data['employer_id'] == $id)
          ->markAsRead();
      } catch (\Throwable $e) {
        // bỏ qua
      }
    }

    toastr()->success("Đã phê duyệt tài khoản Nhà tuyển dụng thành công!", " ");
    return redirect()->back();
  }
  public function updateEmployer(Request $request, $id)
  {
    $validator = Validator::make(
      $request->all(),
      [
        'fullname' => 'required|min:2|max:200',
        'company_name' => 'nullable|max:200',
        'tax_code' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]{10}(-?[0-9]{3})?$/'],
        'business_license_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
        'business_license_url' => 'nullable|url|max:255',
        'location_detail' => 'nullable|max:255',
        'company_website' => 'nullable|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'mobile' => ['nullable', 'regex:/^([0-9]{10})$/'],
        'status' => 'required',
      ],
      [
        'fullname.required' => 'Vui lòng nhập họ và tên người đại diện.',
        'fullname.min' => 'Họ và tên cần có ít nhất 2 ký tự.',
        'fullname.max' => 'Họ và tên không được vượt quá 200 ký tự.',
        'tax_code.regex' => 'Mã số thuế không đúng định dạng (10 số hoặc 13 số).',
        'business_license_file.mimes' => 'Giấy phép kinh doanh phải là tệp ảnh (JPG, PNG, WebP) hoặc PDF.',
        'business_license_file.max' => 'Dung lượng tệp giấy phép kinh doanh tối đa 5MB.',
        'business_license_url.url' => 'Link ảnh giấy phép kinh doanh không hợp lệ.',
        'email.required' => 'Vui lòng nhập địa chỉ email.',
        'email.unique' => 'Email đã tồn tại, vui lòng sử dụng email khác.',
        'email.email' => 'Vui lòng nhập một địa chỉ email hợp lệ.',
        'mobile.regex' => 'Số điện thoại không hợp lệ, vui lòng nhập đúng 10 chữ số.',
        'status.required' => 'Vui lòng chọn trạng thái.',
      ]
    );
    if ($validator->passes()) {
      $user = User::find($id);
      $user->fullname = $request->fullname;
      $user->location_detail = $request->location_detail;
      $user->email = $request->email;
      $user->mobile = $request->mobile;
      $user->status = $request->status;
      $user->save();

      $company = \App\Models\Company::firstOrNew(['user_id' => $user->id]);
      $company->company_name = $request->company_name;
      $company->company_website = $request->company_website;
      if ($request->has('tax_code')) {
        $company->tax_code = preg_replace('/\s+/', '', trim($request->tax_code));
      }

      if ($request->hasFile('business_license_file')) {
        $licFile = $request->file('business_license_file');
        $licExt = strtolower($licFile->getClientOriginalExtension());
        $licFilename = 'license_emp_' . $user->id . '_' . time() . '.' . $licExt;
        $licPath = public_path('uploads/business_licenses');
        if (!file_exists($licPath)) {
          mkdir($licPath, 0777, true);
        }
        $licFile->move($licPath, $licFilename);
        $company->business_license = 'uploads/business_licenses/' . $licFilename;
      } elseif ($request->filled('business_license_url')) {
        $company->business_license = trim($request->business_license_url);
      }
      $company->save();

      toastr()->success("Cập nhật thông tin Nhà tuyển dụng thành công.", ' ');
      return redirect()->back();
    } else {
      return redirect()->back()->withErrors($validator)->withInput();
    }
  }
  public function deleteEmployer($id)
  {
    $employer = User::find($id);
    if ($employer == null) {
      toastr()->error("Tên người dùng không tồn tại", " ");
      return redirect()->back();
    }
    $employer->delete();
    toastr()->success("Xóa thành công", " ");
    return redirect()->route('admin.employer');
  }
}
