<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\MbtiQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MbtiQuestionController extends Controller
{
    /**
     * Danh sách câu hỏi trắc nghiệm MBTI
     */
    public function index(Request $request)
    {
        $query = MbtiQuestion::query();

        // Lọc theo trục tính cách
        if ($request->filled('axis') && $request->axis !== 'all') {
            $query->where('axis', $request->axis);
        }

        // Lọc theo trạng thái
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('is_active', (int) $request->status);
        }

        // Tìm kiếm theo từ khóa
        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('question', 'like', "%{$kw}%")
                  ->orWhere('option_a_text', 'like', "%{$kw}%")
                  ->orWhere('option_b_text', 'like', "%{$kw}%");
            });
        }

        $questions = $query->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(15)
            ->withQueryString();

        // Thống kê số lượng
        $counts = [
            'total' => MbtiQuestion::count(),
            'active' => MbtiQuestion::where('is_active', 1)->count(),
            'inactive' => MbtiQuestion::where('is_active', 0)->count(),
            'EI' => MbtiQuestion::where('axis', 'EI')->count(),
            'SN' => MbtiQuestion::where('axis', 'SN')->count(),
            'TF' => MbtiQuestion::where('axis', 'TF')->count(),
            'JP' => MbtiQuestion::where('axis', 'JP')->count(),
        ];

        return view('admin.mbti_questions.index', compact('questions', 'counts'));
    }

    /**
     * Giao diện thêm câu hỏi mới
     */
    public function create()
    {
        $nextOrder = (MbtiQuestion::max('sort_order') ?? 0) + 1;
        return view('admin.mbti_questions.create', compact('nextOrder'));
    }

    /**
     * Lưu câu hỏi mới
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'axis' => 'required|in:EI,SN,TF,JP',
            'question' => 'required|string|max:1000',
            'option_a_text' => 'required|string|max:500',
            'option_a_value' => 'required|string|in:E,I,S,N,T,F,J,P',
            'option_b_text' => 'required|string|max:500',
            'option_b_value' => 'required|string|in:E,I,S,N,T,F,J,P',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ], [
            'axis.required' => 'Vui lòng chọn trục tính cách MBTI.',
            'question.required' => 'Vui lòng nhập nội dung câu hỏi.',
            'option_a_text.required' => 'Vui lòng nhập nội dung đáp án A.',
            'option_b_text.required' => 'Vui lòng nhập nội dung đáp án B.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        MbtiQuestion::create([
            'axis' => $request->axis,
            'question' => trim($request->question),
            'option_a_text' => trim($request->option_a_text),
            'option_a_value' => strtoupper(trim($request->option_a_value)),
            'option_b_text' => trim($request->option_b_text),
            'option_b_value' => strtoupper(trim($request->option_b_value)),
            'sort_order' => $request->sort_order ?: ((MbtiQuestion::max('sort_order') ?? 0) + 1),
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : true,
        ]);

        toastr()->success('Thêm câu hỏi trắc nghiệm MBTI thành công.', ' ');
        return redirect()->route('admin.mbtiQuestions.index');
    }

    /**
     * Giao diện chỉnh sửa câu hỏi
     */
    public function edit($id)
    {
        $question = MbtiQuestion::findOrFail($id);
        return view('admin.mbti_questions.edit', compact('question'));
    }

    /**
     * Cập nhật câu hỏi
     */
    public function update(Request $request, $id)
    {
        $question = MbtiQuestion::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'axis' => 'required|in:EI,SN,TF,JP',
            'question' => 'required|string|max:1000',
            'option_a_text' => 'required|string|max:500',
            'option_a_value' => 'required|string|in:E,I,S,N,T,F,J,P',
            'option_b_text' => 'required|string|max:500',
            'option_b_value' => 'required|string|in:E,I,S,N,T,F,J,P',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ], [
            'axis.required' => 'Vui lòng chọn trục tính cách MBTI.',
            'question.required' => 'Vui lòng nhập nội dung câu hỏi.',
            'option_a_text.required' => 'Vui lòng nhập nội dung đáp án A.',
            'option_b_text.required' => 'Vui lòng nhập nội dung đáp án B.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $question->update([
            'axis' => $request->axis,
            'question' => trim($request->question),
            'option_a_text' => trim($request->option_a_text),
            'option_a_value' => strtoupper(trim($request->option_a_value)),
            'option_b_text' => trim($request->option_b_text),
            'option_b_value' => strtoupper(trim($request->option_b_value)),
            'sort_order' => $request->sort_order ?? $question->sort_order,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : false,
        ]);

        toastr()->success('Cập nhật câu hỏi MBTI thành công.', ' ');
        return redirect()->route('admin.mbtiQuestions.index');
    }

    /**
     * Bật / tắt nhanh trạng thái hiển thị
     */
    public function toggleStatus($id)
    {
        $question = MbtiQuestion::findOrFail($id);
        $question->is_active = !$question->is_active;
        $question->save();

        $statusText = $question->is_active ? 'Đã bật câu hỏi.' : 'Đã tạm ẩn câu hỏi.';
        toastr()->success($statusText, ' ');
        return redirect()->back();
    }

    /**
     * Xóa câu hỏi
     */
    public function destroy($id)
    {
        $question = MbtiQuestion::findOrFail($id);
        $question->delete();

        toastr()->success('Đã xóa câu hỏi thành công.', ' ');
        return redirect()->route('admin.mbtiQuestions.index');
    }
}
