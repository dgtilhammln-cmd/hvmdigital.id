<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminRoleMiddleware
{
    /**
     * Validasi role admin/tim + izin halaman spesifik (anti-bypass URL).
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $userRole = session('admin_role', 'admin');

        if (!empty($roles) && $userRole !== 'admin' && !in_array($userRole, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk masuk ke halaman ini.');
        }

        if ($adminId = session('admin_id')) {
            $user = User::find($adminId);
            $pageKey = User::pageKeyForRouteName($request->route()?->getName());
            if ($user && $pageKey !== null && !$user->canAccessPage($pageKey)) {
                abort(403, 'Anda tidak memiliki izin akses untuk halaman ini.');
            }
        }

        return $next($request);
    }
}
