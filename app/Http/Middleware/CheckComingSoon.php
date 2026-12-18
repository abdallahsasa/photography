<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\WebsiteSetting;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CheckComingSoon
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Don't apply to filament admin panel, livewire, or API routes
        if ($request->is('admin*') || $request->is('livewire*') || $request->is('api*')) {
            return $next($request);
        }

        try {
            // Ensure table exists to prevent errors during initial setup or before migration
            if (Schema::hasTable('website_settings')) {
                $settings = WebsiteSetting::first();
                if ($settings && $settings->is_coming_soon) {
                    return response()->view('pages.coming-soon', [], 503);
                }
            }
        } catch (\Exception $e) {
            Log::error('CheckComingSoon middleware failed', [
                'message' => $e->getMessage(),
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
            ]);
        }

        return $next($request);
    }
}
