<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    public function home(Request $request): View
    {
        $company = $this->company($request);
        $home = $company->pages()->where('slug', 'home')->where('status', 'published')->first();
        $about = $company->pages()->where('slug', 'about')->where('status', 'published')->first();
        $posts = $this->published(Post::query(), $company)->latest('published_at')->limit(3)->get();
        $projects = $this->published(Project::query(), $company)->latest('published_at')->limit(3)->get();
        $products = $this->published(Product::query(), $company)->latest('published_at')->limit(3)->get();
        $companies = $company->type === 'group'
            ? Company::query()->where('type', 'business')->where('is_active', true)->get()
            : collect();

        return view('site.home', compact('company', 'home', 'about', 'posts', 'projects', 'products', 'companies'));
    }

    public function contentIndex(Request $request): View
    {
        $company = $this->company($request);
        $posts = $this->published(Post::query(), $company)
            ->latest('published_at')
            ->paginate(12);

        return view('site.posts.index', compact('company', 'posts'));
    }

    public function contentShow(Request $request, string $slug): View
    {
        $company = $this->company($request);
        $post = $this->published(Post::query(), $company)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('site.posts.show', compact('company', 'post'));
    }

    public function projects(Request $request): View
    {
        $company = $this->company($request);
        $projects = $this->published(Project::query(), $company)->latest('published_at')->paginate(12);

        return view('site.projects.index', compact('company', 'projects'));
    }

    public function projectShow(Request $request, string $slug): View
    {
        $company = $this->company($request);
        $project = $this->published(Project::query(), $company)->where('slug', $slug)->firstOrFail();

        return view('site.projects.show', compact('company', 'project'));
    }

    public function products(Request $request): View
    {
        $company = $this->company($request);
        $products = $this->published(Product::query(), $company)
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('site.products.index', compact('company', 'products'));
    }

    public function productShow(Request $request, string $slug): View
    {
        $company = $this->company($request);
        $product = $this->published(Product::query(), $company)->where('slug', $slug)->firstOrFail();

        return view('site.products.show', compact('company', 'product'));
    }

    public function page(Request $request, string $slug): View
    {
        $company = $this->company($request);
        $page = $company->pages()->where('slug', $slug)->where('status', 'published')->where('published_at', '<=', now())->firstOrFail();

        return view('site.page', compact('company', 'page'));
    }

    public function inquiry(Request $request): RedirectResponse
    {
        $company = $this->company($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:5000'],
            'source' => ['nullable', 'string', 'max:50'],
        ]);

        $company->inquiries()->create($data + ['source' => $data['source'] ?? 'website', 'status' => 'new']);

        return back()->with('success', 'Terima kasih. Pesan Anda sudah diterima oleh tim kami.');
    }

    public function sitemap(Request $request): Response
    {
        $company = $this->company($request);
        $pages = $company->pages()->where('status', 'published')->where('slug', '!=', 'home')->get();
        $posts = $this->published(Post::query(), $company)->get();
        $projects = $this->published(Project::query(), $company)->get();
        $products = $this->published(Product::query(), $company)->get();
        $landings = collect(config('product-landings'))
            ->filter(fn (array $landing) => $landing['company'] === $company->slug)
            ->keys();

        return response()
            ->view('site.sitemap', compact('pages', 'posts', 'projects', 'products', 'landings'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        return response("User-agent: *\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n", 200)
            ->header('Content-Type', 'text/plain');
    }

    private function company(Request $request): Company
    {
        return $request->attributes->get('currentCompany')
            ?? Company::query()->where('slug', $request->attributes->get('siteSlug', config('sites.default')))->firstOrFail();
    }

    private function published($query, Company $company)
    {
        return $query->whereBelongsTo($company)->where('status', 'published')->where('published_at', '<=', now());
    }
}
