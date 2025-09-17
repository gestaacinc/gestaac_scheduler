<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminActionLogger
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $isAdminPath = $request->is('admin/*');
        $isWrite = in_array($request->method(), ['POST','PUT','PATCH','DELETE'], true);

        $response = $next($request);

        if ($isAdminPath && $isWrite) {
            try {
                AuditLog::create([
                    'user_id' => $user?->id,
                    'action' => $request->route()?->getName() ?: ($request->method().' '.$request->path()),
                    'entity_type' => null,
                    'entity_id' => null,
                    'meta' => [
                        'request' => [
                            'method' => $request->method(),
                            'path' => $request->path(),
                            'input' => $request->except(['password','password_confirmation','_token']),
                        ],
                        'status' => $response->getStatusCode(),
                    ],
                    'ip' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 1024),
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $response;
    }
}
