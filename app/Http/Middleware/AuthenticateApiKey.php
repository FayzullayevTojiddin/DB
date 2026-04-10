<?php

namespace App\Http\Middleware;

use App\Models\Developer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $apiKey = $request->header('X-API-Key') ?? $request->query('api_key');

        if (!$apiKey) {
            return response()->json(['message' => 'API kalit talab qilinadi.'], 401);
        }

        $developer = Developer::where('api_key', $apiKey)->where('is_active', true)->first();

        if (!$developer) {
            return response()->json(['message' => 'Noto\'g\'ri yoki nofaol API kalit.'], 401);
        }

        if ($permission && !$developer->hasPermission($permission)) {
            return response()->json(['message' => 'Ruxsat berilmagan.'], 403);
        }

        $developer->update(['last_used_at' => now()]);

        $request->merge(['developer' => $developer]);
        $request->setUserResolver(fn () => $developer->user);

        return $next($request);
    }
}
