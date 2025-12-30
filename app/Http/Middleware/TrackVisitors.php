<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Visitor;

class TrackVisitors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ignore API and asset requests (optional, but good practice)
        if ($request->is('api/*') || $request->is('storage/*') || $request->is('filament/*') || $request->is('admin/*')) {
             return $next($request);
        }

        // Track only if meaningful simple strategy: 1 visit per session per day?
        // Or just log every request? "Visitor tracking" usually means logging.
        // For line chart "Day/Week/Month", simply logging occurrences is easiest.
        // We can group by IP later for "Unique Visitors".
        
        // Simple Duplicate Check: Don't log if same IP within last hour?
        // Let's implement a simple "Log if not exists in last 1 hour"
        
        $ip = $request->ip();
        $exists = Visitor::where('ip_address', $ip)
            ->where('created_at', '>=', now()->subHour())
            ->exists();
            
        if (!$exists) {
            Visitor::create([
                'ip_address' => $ip,
                'user_agent' => $request->userAgent(),
                'user_id' => auth()->id(),
            ]);
        }

        return $next($request);
    }
}
