<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ResolveCompany
{
    public function handle(Request $request, Closure $next): Response
    {
        $hostHeader = $request->headers->get('host', $request->getHost());
        $host = strtolower(parse_url("http://{$hostHeader}", PHP_URL_HOST) ?: $request->getHost());
        $fallbackSlug = config('sites.hosts', [])[$host] ?? config('sites.default');
        $company = null;

        if (Schema::hasTable('companies')) {
            $company = Company::query()
                ->where('is_active', true)
                ->where(function ($query) use ($host, $fallbackSlug) {
                    $query->where('domain', $host)->orWhere('slug', $fallbackSlug);
                })
                ->first();
        }

        $siteSlug = $company?->slug ?? $fallbackSlug;

        $request->attributes->set('currentCompany', $company);
        $request->attributes->set('siteSlug', $siteSlug);
        app()->instance('currentCompany', $company);

        view()->share('currentCompany', $company);
        view()->share('siteSlug', $siteSlug);

        return $next($request);
    }
}
