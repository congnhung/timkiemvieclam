<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Services\CareerHandbookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HandbookAdminController extends Controller
{
    protected CareerHandbookService $handbookService;

    public function __construct(CareerHandbookService $handbookService)
    {
        $this->handbookService = $handbookService;
    }

    /**
     * Danh sách bài viết Cẩm nang nghề nghiệp trong Admin
     */
    public function index(Request $request)
    {
        $allArticles = $this->handbookService->getAllForAdmin();
        $categories = $this->handbookService->getCategories();

        $totalCount = count($allArticles);
        $publishedCount = count(array_filter($allArticles, fn($a) => (int) ($a['status'] ?? 1) === 1));
        $draftCount = $totalCount - $publishedCount;

        $keyword = trim((string) $request->input('keyword', ''));
        $selectedCategory = (string) $request->input('category', 'all');
        $selectedStatus = (string) $request->input('status', 'all');

        $articles = array_values(array_filter($allArticles, function (array $article) use ($keyword, $selectedCategory, $selectedStatus) {
            if ($selectedCategory !== '' && $selectedCategory !== 'all' && ($article['category'] ?? '') !== $selectedCategory) {
                return false;
            }

            if ($selectedStatus !== '' && $selectedStatus !== 'all' && (string) ($article['status'] ?? 1) !== $selectedStatus) {
                return false;
            }

            if ($keyword !== '') {
                $inTitle = mb_stripos($article['title'] ?? '', $keyword) !== false;
                $inExcerpt = mb_stripos($article['excerpt'] ?? ($article['summary'] ?? ''), $keyword) !== false;
                $inSlug = mb_stripos($article['slug'] ?? '', $keyword) !== false;
                if (!$inTitle && !$inExcerpt && !$inSlug) {
                    return false;
                }
            }

            return true;
        }));

        return view('admin.handbook.index', [
            'articles'         => $articles,
            'categories'       => $categories,
            'totalCount'       => $totalCount,
            'publishedCount'   => $publishedCount,
            'draftCount'       => $draftCount,
            'keyword'          => $keyword,
            'selectedCategory' => $selectedCategory,
            'selectedStatus'   => $selectedStatus,
        ]);
    }

    /**
     * Màn hình tạo bài viết Cẩm nang mới
     */
    public function create()
    {
        $categories = array_values(array_filter(
            $this->handbookService->getCategories(),
            fn($cat) => ($cat['id'] ?? '') !== 'all'
        ));

        return view('admin.handbook.form', [
            'article'    => null,
            'categories' => $categories,
            'isEdit'     => false,
        ]);
    }

    /**
     * Lưu bài viết Cẩm nang mới
     */
    public function store(Request $request)
    {
        $validator = $this->validateArticle($request);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $this->handbookService->saveArticle($request->only([
            'title',
            'category',
            'image',
            'read_time',
            'excerpt',
            'content',
            'status',
        ]));

        toastr()->success('Đã thêm bài viết cẩm nang mới thành công!', 'Thành công');
        return redirect()->route('admin.handbook.index');
    }

    /**
     * Màn hình chỉnh sửa bài viết Cẩm nang
     */
    public function edit($slug)
    {
        $article = $this->handbookService->getBySlug((string) $slug, true);
        if (!$article) {
            toastr()->error('Bài viết cẩm nang không tồn tại.', 'Lỗi');
            return redirect()->route('admin.handbook.index');
        }

        $categories = array_values(array_filter(
            $this->handbookService->getCategories(),
            fn($cat) => ($cat['id'] ?? '') !== 'all'
        ));

        return view('admin.handbook.form', [
            'article'    => $article,
            'categories' => $categories,
            'isEdit'     => true,
        ]);
    }

    /**
     * Cập nhật bài viết Cẩm nang theo slug
     */
    public function update(Request $request, $slug)
    {
        $existing = $this->handbookService->getBySlug((string) $slug, true);
        if (!$existing) {
            toastr()->error('Bài viết cẩm nang không tồn tại.', 'Lỗi');
            return redirect()->route('admin.handbook.index');
        }

        $validator = $this->validateArticle($request);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $this->handbookService->saveArticle($request->only([
            'title',
            'category',
            'image',
            'read_time',
            'excerpt',
            'content',
            'status',
        ]), (string) $slug);

        toastr()->success('Đã cập nhật bài viết cẩm nang thành công!', 'Thành công');
        return redirect()->route('admin.handbook.index');
    }

    /**
     * Xóa bài viết Cẩm nang theo slug
     */
    public function destroy($slug)
    {
        $deleted = $this->handbookService->deleteArticle((string) $slug);

        if (!$deleted) {
            toastr()->error('Không tìm thấy bài viết cần xóa.', 'Lỗi');
            return redirect()->route('admin.handbook.index');
        }

        toastr()->success('Đã xóa bài viết cẩm nang thành công!', 'Thành công');
        return redirect()->route('admin.handbook.index');
    }

    /**
     * Kiểm tra dữ liệu đầu vào bài viết
     */
    protected function validateArticle(Request $request)
    {
        return Validator::make(
            $request->all(),
            [
                'title'     => 'required|string|max:255',
                'category'  => 'required|string|in:cv_tips,interview,salary_law,career_growth,tech_trend',
                'image'     => 'nullable|string|max:1000',
                'read_time' => 'required|string|max:50',
                'excerpt'   => 'required|string|max:1000',
                'content'   => 'required|string',
                'status'    => 'required|in:0,1',
            ],
            [
                'title.required'     => 'Vui lòng nhập tiêu đề bài viết.',
                'title.max'          => 'Tiêu đề bài viết không được vượt quá 255 ký tự.',
                'category.required'  => 'Vui lòng chọn chuyên mục bài viết.',
                'category.in'        => 'Chuyên mục đã chọn không hợp lệ.',
                'image.max'          => 'Đường dẫn ảnh không được vượt quá 1000 ký tự.',
                'read_time.required' => 'Vui lòng nhập thời lượng đọc (VD: 5 phút đọc).',
                'read_time.max'      => 'Thời lượng đọc không được vượt quá 50 ký tự.',
                'excerpt.required'   => 'Vui lòng nhập đoạn tóm tắt ngắn (Excerpt) cho bài viết.',
                'excerpt.max'        => 'Đoạn tóm tắt không được vượt quá 1000 ký tự.',
                'content.required'   => 'Vui lòng nhập nội dung chi tiết bài viết.',
                'status.required'    => 'Vui lòng chọn trạng thái hiển thị.',
                'status.in'          => 'Trạng thái không hợp lệ.',
            ]
        );
    }
}
