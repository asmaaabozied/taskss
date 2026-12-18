<?php

namespace App\Http\Middleware;

use App\Models\AdminToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminTokenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken() ?: $request->query('token');

        if (! $plainToken) {
            return response()->json([
                'message' => 'غير مصرح لك بالوصول. يرجى تسجيل الدخول أولاً.',
            ], 401);
        }

        $hashed = hash('sha256', $plainToken);
        $tokenRecord = AdminToken::with('user')
            ->where('token', $hashed)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->first();

        if (! $tokenRecord || ! $tokenRecord->user) {
            return response()->json([
                'message' => 'انتهت صلاحية الجلسة. يرجى تسجيل الدخول مجدداً.',
            ], 401);
        }

        $tokenRecord->forceFill(['last_used_at' => now()])->save();
        $request->setUserResolver(fn () => $tokenRecord->user);
        $request->attributes->set('admin_token_record', $tokenRecord);

        return $next($request);
    }
}
