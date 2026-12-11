<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use App\Services\CareerHandbookService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(CareerHandbookService $handbookService): Response
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('jobs'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('companies'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('career.handbook'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('cv.templates'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('tools.salary'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('tools.mbti'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('tools.insurance'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('hr.nexus'), 'priority' => '0.6', 'changefreq' => 'monthly'],
        ];

        try {
            $jobs = Job::where('status', 1)
                ->select('id', 'updated_at')
                ->orderByDesc('updated_at')
                ->limit(1000)
                ->get();

            foreach ($jobs as $job) {
                $urls[] = [
                    'loc' => route('jobDetail', $job->id),
                    'lastmod' => optional($job->updated_at)->toAtomString(),
                    'priority' => '0.8',
                    'changefreq' => 'daily',
                ];
            }

            $companies = User::where('role', 'employer')
                ->where('status', 1)
                ->select('id', 'updated_at')
                ->orderByDesc('updated_at')
                ->limit(500)
                ->get();

            foreach ($companies as $company) {
                $urls[] = [
                    'loc' => route('company.detail', $company->id),
                    'lastmod' => optional($company->updated_at)->toAtomString(),
                    'priority' => '0.7',
                    'changefreq' => 'weekly',
                ];
            }
        } catch (\Throwable $e) {
            // Fall back to static URLs if database is temporarily unavailable
        }

        try {
            foreach ($handbookService->getAllArticles() as $article) {
                if (!empty($article['slug'])) {
                    $urls[] = [
                        'loc' => route('career.handbook.detail', $article['slug']),
                        'priority' => '0.7',
                        'changefreq' => 'monthly',
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Ignore handbook errors
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            if (!empty($item['lastmod'])) {
                $xml .= '    <lastmod>' . $item['lastmod'] . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . $item['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $item['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
