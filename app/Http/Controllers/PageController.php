<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Article;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        return view('pages.services', ['services' => config('content.services')]);
    }

    public function service(string $service): View
    {
        $serviceData = config("content.services.{$service}");
        abort_if($serviceData === null, 404);

        return view('pages.service-detail', ['service' => $serviceData, 'slug' => $service]);
    }

    public function products(): View
    {
        return view('pages.products', ['products' => config('content.products')]);
    }

    public function projects(): View
    {
        return view('pages.projects', ['projects' => Portfolio::published()->orderBy('sort_order')->latest('year')->get()]);
    }

    public function project(string $project): View
    {
        $projectData = Portfolio::published()->where('slug', $project)->firstOrFail();

        return view('pages.project-detail', ['project' => $projectData]);
    }

    public function blogs(): View
    {
        $articles = Article::published()->latest('published_at')->paginate(6);

        return view('pages.blogs', [
            'articles' => $articles,
        ]);
    }

    public function article(string $article): View
    {
        $articleData = Article::published()->where('slug', $article)->firstOrFail();

        return view('pages.article', ['article' => $articleData]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function submitContact(ContactRequest $request): RedirectResponse
    {
        $request->validated();

        return back()->with('status', 'Terima kasih. Pesan Anda telah diterima dan tim kami akan segera menghubungi Anda.');
    }

    public function whatsapp(): RedirectResponse
    {
        $company = config('content.company');
        $query = Arr::query(['text' => $company['whatsapp_message']]);

        return redirect()->away("https://wa.me/{$company['phone']}?{$query}");
    }
}
