<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ApplySiteSettings
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Schema::hasTable('site_settings')) {
            SiteSetting::query()->get(['key', 'value'])->each(function (SiteSetting $setting): void {
                $content = config('content');
                Arr::set($content, $setting->key, $setting->value);
                config(['content' => $content]);
            });
        }

        return $next($request);
    }
}
