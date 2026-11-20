<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployerController extends Controller
{
  public function getEmployer(Request $request)
  {
    $employers = User::where('role', 'employer');
    if (!empty($request->keyword)) {
      $kw = trim($request->keyword);
      $employers = $employers->where(function ($q) use ($kw) {
        $q->where('fullname', 'like', '%' . $kw . '%')
          ->orWhereHas('company', function ($cq) use ($kw) {
            $cq->where('company_name', 'like', '%' . $kw . '%');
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
  public function editEmployer($id)
  {
    if (!ctype_digit($id)) {
      return view("errors.404");
    }
    $employers = User::where('role', 'employer')->orderBy('updated_at', 'DESC')->paginate(5);
    $employer = User::where('role', 'employer')->findOrFail($id);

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

      \App\Models\Company::updateOrCreate(
        ['user_id' => $user->id],
        [
          'company_name' => $request->company_name,
          'company_website' => $request->company_website,
        ]
      );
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
