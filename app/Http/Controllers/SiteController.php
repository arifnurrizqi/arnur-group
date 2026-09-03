<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(Request $request): View
    {
        $slug = $request->attributes->get('siteSlug', config('sites.default'));
        $view = config("sites.views.{$slug}", config('sites.views.group'));

        return view($view);
    }

    public function contentIndex(Request $request): View
    {
        $company = $request->attributes->get('currentCompany');
        $posts = Post::query()
            ->when($company, fn ($query) => $query->whereBelongsTo($company))
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(12);

        return view('content.index', compact('posts'));
    }

    public function contentShow(Request $request, string $slug): View
    {
        $company = $request->attributes->get('currentCompany');
        $post = Post::query()
            ->when($company, fn ($query) => $query->whereBelongsTo($company))
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('content.show', compact('post'));
    }
}
