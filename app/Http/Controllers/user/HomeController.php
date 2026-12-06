<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Careers;
use App\Models\Job;
use App\Models\SavedJob;
use App\Models\Banner;
use App\Models\User;
use App\Services\CareerHandbookService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {

        $careers = Careers::where('status', 1)
                  ->where('isPopular', 1)
                  ->orderBy('name', 'ASC')
                  ->withCount('jobs')
                  ->get()
                  ->chunk(4);

        $newCareers = Careers::where('status', 1)
                    ->orderBy('name','ASC')
                    ->get();

        $featureJobs = Job::where('status', 1)
            ->where('isFeatured', 1)
            ->with('jobType', 'user')
            ->orderByRaw("CASE WHEN expiration_date IS NOT NULL AND DATE(expiration_date) < CURDATE() THEN 1 ELSE 0 END ASC")
            ->orderBy('created_at', 'DESC')
            ->take(6)
            ->get()
            ->map(function ($job) {
                $job->is_saved = Auth::check() && SavedJob::where([
                    'user_id' => Auth::id(),
                    'job_id' => $job->id
                ])->exists();
                return $job;
        });


        $latesJobs = Job::where('status', 1)
            ->with('jobType', 'user')
            ->orderByRaw("CASE WHEN expiration_date IS NOT NULL AND DATE(expiration_date) < CURDATE() THEN 1 ELSE 0 END ASC")
            ->orderBy('created_at', 'DESC')
            ->take(6)
            ->get()
            ->map(function ($job) {
                $job->is_saved = Auth::check() && SavedJob::where([
                    'user_id' => Auth::id(),
                    'job_id' => $job->id
                ])->exists();
                return $job;
        });

        
        $provinces = config('vietnam_provinces_34.provinces', []);

        $banners = Banner::where('status', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->get();

        // Top employers: query job counts via jobs table, then load user info
        $topEmployerIds = Job::where('status', 1)
            ->whereNotNull('user_id')
            ->select('user_id', \Illuminate\Support\Facades\DB::raw('COUNT(*) as jobs_count'))
            ->groupBy('user_id')
            ->orderByDesc('jobs_count')
            ->take(12)
            ->pluck('jobs_count', 'user_id');

        $topEmployers = User::whereIn('id', $topEmployerIds->keys())
            ->where('role', 'employer')
            ->get()
            ->map(function($u) use ($topEmployerIds) {
                $u->jobs_count = $topEmployerIds[$u->id] ?? 0;
                return $u;
            })
            ->sortByDesc('jobs_count')
            ->values();

        return view('front.home', [
            'careers'       => $careers,
            'featureJobs'   => $featureJobs,
            'latesJobs'     => $latesJobs,
            'newCareers'    => $newCareers,
            'provinces'     => $provinces,
            'banners'       => $banners,
            'topEmployers'  => $topEmployers,
        ]);
    }

    /**
     * Màn hình Cẩm nang nghề nghiệp
     */
    public function careerHandbook(Request $request, CareerHandbookService $handbookService)
    {
        $selectedCategory = $request->input('category', 'all');
        $keyword = trim($request->input('keyword', ''));

        $categories = $handbookService->getCategories();
        $allArticles = $handbookService->getAllArticles();

        // Lọc bài viết
        $articles = array_filter($allArticles, function ($article) use ($selectedCategory, $keyword) {
            $matchCat = ($selectedCategory === 'all' || $article['category'] === $selectedCategory);
            $matchKeyword = empty($keyword) || 
                            mb_stripos($article['title'], $keyword) !== false || 
                            mb_stripos($article['summary'], $keyword) !== false;
            return $matchCat && $matchKeyword;
        });

        // Bài viết tiêu điểm (Featured)
        $featuredArticle = $allArticles[0] ?? null;

        // Thống kê nhanh
        $totalArticles = count($allArticles);
        $totalViews = array_sum(array_column($allArticles, 'views'));

        return view('front.handbook.index', [
            'categories'       => $categories,
            'articles'         => array_values($articles),
            'featuredArticle'  => $featuredArticle,
            'selectedCategory' => $selectedCategory,
            'keyword'          => $keyword,
            'totalArticles'    => $totalArticles,
            'totalViews'       => $totalViews,
        ]);
    }

    /**
     * Chi tiết bài viết Cẩm nang
     */
    public function careerHandbookDetail(string $slug, CareerHandbookService $handbookService)
    {
        $article = $handbookService->getArticleBySlug($slug);

        if (!$article) {
            return redirect()->route('career.handbook')->with('error', 'Bài viết không tồn tại hoặc đã được chuyển dời!');
        }

        $relatedArticles = $handbookService->getRelatedArticles($slug, $article['category'], 3);

        return view('front.handbook.detail', [
            'article'         => $article,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
