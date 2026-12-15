<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $this->authorize('viewAny', Article::class);

        return view('admin.dashboard', [
            'articleCount' => Article::count(),
            'publishedArticleCount' => Article::published()->count(),
            'portfolioCount' => Portfolio::count(),
            'publishedPortfolioCount' => Portfolio::published()->count(),
            'settingCount' => SiteSetting::count(),
            'recentArticles' => Article::latest('updated_at')->limit(5)->get(),
            'recentPortfolios' => Portfolio::latest('updated_at')->limit(5)->get(),
        ]);
    }
}
