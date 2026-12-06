<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
  public function getUser(Request $request)
  {
    $query = User::where('role', 'user');

    if (!empty($request->keyword)) {
      $query->where(function ($q) use ($request) {
        $q->where('fullname', 'like', '%' . $request->keyword . '%')
          ->orWhere('email', 'like', '%' . $request->keyword . '%')
          ->orWhere('mobile', 'like', '%' . $request->keyword . '%');
      });
    }

    if (!empty($request->date)) {
      $query->whereDate('created_at', $request->date);
    }

    if ($request->has('status') && $request->status !== '' && $request->status !== 'all') {
      $query->where('status', (int) $request->status);
    }

    $allCount = User::where('role', 'user')->count();
    $activeCount = User::where('role', 'user')->where('status', 1)->count();
    $lockedCount = User::where('role', 'user')->where('status', 2)->count();

    $users = $query->latest()->paginate(10)->withQueryString();

    return view('admin.user.list', compact('users', 'allCount', 'activeCount', 'lockedCount'));
  }

  public function storeUser(Request $request)
  {
    $validator = Validator::make(
      $request->all(),
      [
        'fullname' => 'required|min:2|max:200',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|max:100',
        'mobile' => ['nullable', 'regex:/^([0-9]{10})$/', 'starts_with:0'],
        'status' => 'required|in:1,2',
      ],
      [
        'fullname.required' => 'Vui lòng nhập họ và tên ứng viên.',
        'fullname.min' => 'Họ và tên cần có ít nhất 2 ký tự.',
        'email.required' => 'Vui lòng nhập địa chỉ email.',
        'email.email' => 'Địa chỉ email không hợp lệ.',
        'email.unique' => 'Email này đã tồn tại trên hệ thống.',
        'password.required' => 'Vui lòng nhập mật khẩu.',
        'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
        'mobile.regex' => 'Số điện thoại phải gồm đúng 10 chữ số.',
        'mobile.starts_with' => 'Số điện thoại phải bắt đầu bằng số 0.',
        'status.required' => 'Vui lòng chọn trạng thái.',
      ]
    );

    if ($validator->fails()) {
      return redirect()->back()->withErrors($validator, 'createUser')->withInput();
    }

    $user = new User();
    $user->fullname = trim($request->fullname);
    $user->email = trim($request->email);
    $user->password = Hash::make($request->password);
    $user->mobile = $request->mobile ? trim($request->mobile) : null;
    $user->role = 'user';
    $user->status = (int) $request->status;
    $user->save();

    toastr()->success('Thêm tài khoản ứng viên mới thành công!', ' ');
    return redirect()->route('admin.user');
  }

  public function editUser($id)
  {
    if (!ctype_digit((string) $id)) {
      return view("errors.404");
    }

    $users = User::where('role', 'user')->orderBy('updated_at', 'DESC')->paginate(10)->withQueryString();
    $user = User::where('role', 'user')->findOrFail($id);

    return view('admin.user.edit', compact('users', 'user'));
  }

  public function updateUser(Request $request, $id)
  {
    $user = User::where('role', 'user')->findOrFail($id);

    $validator = Validator::make(
      $request->all(),
      [
        'fullname' => 'required|min:2|max:200',
        'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
        'mobile' => ['nullable', 'regex:/^([0-9]{10})$/', 'starts_with:0'],
        'status' => 'required|in:1,2',
      ],
      [
        'fullname.required' => 'Vui lòng nhập họ và tên.',
        'fullname.min' => 'Họ và tên cần có ít nhất 2 ký tự.',
        'fullname.max' => 'Họ và tên không được vượt quá 200 ký tự.',
        'email.required' => 'Vui lòng nhập địa chỉ email.',
        'email.unique' => 'Email đã tồn tại, vui lòng sử dụng email khác.',
        'email.email' => 'Vui lòng nhập một địa chỉ email hợp lệ.',
        'mobile.regex' => 'Số điện thoại không hợp lệ, vui lòng nhập đúng 10 chữ số.',
        'mobile.starts_with' => 'Số điện thoại phải bắt đầu bằng số 0.',
        'status.required' => 'Vui lòng chọn trạng thái.',
      ]
    );

    if ($validator->passes()) {
      $user->fullname = trim($request->fullname);
      $user->email = trim($request->email);
      $user->mobile = $request->mobile ? trim($request->mobile) : null;
      $user->status = (int) $request->status;
      $user->save();

      $statusMsg = ((int) $user->status === 2) ? 'Đã khóa tài khoản ứng viên thành công.' : 'Cập nhật trạng thái ứng viên thành công.';
      toastr()->success($statusMsg, ' ');
      return redirect()->route('admin.user');
    } else {
      return redirect()->back()->withErrors($validator)->withInput();
    }
  }

  public function toggleStatus($id)
  {
    $user = User::where('role', 'user')->findOrFail($id);
    $user->status = ((int) $user->status === 1) ? 2 : 1;
    $user->save();

    $statusMsg = ((int) $user->status === 2) ? 'Đã khóa tài khoản ứng viên.' : 'Đã mở khóa tài khoản ứng viên.';
    toastr()->success($statusMsg, ' ');
    return redirect()->back();
  }

  public function deleteUser($id)
  {
    $user = User::where('role', 'user')->find($id);
    if ($user == null) {
      toastr()->error("Tài khoản ứng viên không tồn tại", " ");
      return redirect()->back();
    }
    $user->delete();
    toastr()->success("Xóa ứng viên thành công", " ");
    return redirect()->route('admin.user');
  }
}
