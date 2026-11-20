<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\JobType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobTypeController extends Controller
{
  public function index(Request $request)
  {
    $jobTypes = JobType::withCount('jobs')
      ->orderBy('created_at', 'DESC')
      ->orderBy('id', 'DESC');

    if (!empty($request->keyword)) {
      $jobTypes = $jobTypes->where('name', 'like', '%' . trim($request->keyword) . '%');
    }
    if (!empty($request->date)) {
      $jobTypes = $jobTypes->whereDate('created_at', $request->date);
    }

    $jobTypes = $jobTypes->paginate(10)->withQueryString();
    return view('admin.job_type.list', compact('jobTypes'));
  }

  public function store(Request $request)
  {
    $validator = Validator::make(
      $request->all(),
      [
        'name' => 'required|max:200|unique:job_types,name',
        'status' => 'required|in:0,1',
      ],
      [
        'name.required' => 'Vui lòng nhập tên hình thức làm việc.',
        'name.max' => 'Tên không được vượt quá 200 ký tự.',
        'name.unique' => 'Tên này đã được sử dụng, vui lòng chọn tên khác.',
        'status.required' => 'Vui lòng chọn trạng thái.',
        'status.in' => 'Trạng thái không hợp lệ.',
      ]
    );

    if ($validator->passes()) {
      JobType::create([
        'name' => trim($request->name),
        'status' => (int) $request->status,
      ]);
      toastr()->success('Bạn đã thêm thành công.', ' ');
      return redirect()->route('admin.jobType');
    }

    return redirect()->back()->withErrors($validator)->withInput();
  }

  public function edit($id)
  {
    if (!ctype_digit((string) $id)) {
      return view('errors.404');
    }

    $jobTypes = JobType::withCount('jobs')
      ->orderBy('created_at', 'DESC')
      ->orderBy('id', 'DESC')
      ->paginate(10);
    $jobType = JobType::withCount('jobs')->findOrFail($id);

    return view('admin.job_type.edit', compact('jobTypes', 'jobType'));
  }

  public function update(Request $request, $id)
  {
    $jobType = JobType::findOrFail($id);

    $validator = Validator::make(
      $request->all(),
      [
        'name' => 'required|max:200|unique:job_types,name,' . $jobType->id,
        'status' => 'required|in:0,1',
      ],
      [
        'name.required' => 'Vui lòng nhập tên hình thức làm việc.',
        'name.max' => 'Tên không được vượt quá 200 ký tự.',
        'name.unique' => 'Tên này đã được sử dụng, vui lòng chọn tên khác.',
        'status.required' => 'Vui lòng chọn trạng thái.',
        'status.in' => 'Trạng thái không hợp lệ.',
      ]
    );

    if ($validator->passes()) {
      $jobType->update([
        'name' => trim($request->name),
        'status' => (int) $request->status,
      ]);
      toastr()->success('Cập nhật thành công.', ' ');
      return redirect()->route('admin.jobType');
    }

    return redirect()->back()->withErrors($validator)->withInput();
  }

  public function destroy($id)
  {
    $jobType = JobType::withCount('jobs')->find($id);
    if ($jobType == null) {
      toastr()->error('Hình thức làm việc không tồn tại.', ' ');
      return redirect()->back();
    }

    if ($jobType->jobs_count > 0) {
      toastr()->warning('Không thể xóa hình thức làm việc này vì đang có ' . $jobType->jobs_count . ' tin tuyển dụng sử dụng.', ' ');
      return redirect()->back();
    }

    $jobType->delete();
    toastr()->success('Xóa thành công', ' ');
    return redirect()->route('admin.jobType');
  }
}
