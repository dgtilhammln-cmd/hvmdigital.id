<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('admin_logged_in') || !session('admin_id')) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        User::ensurePermissionsSchema();
        $user = User::find(session('admin_id'));

        if (!$user || !$user->isAdmin()) {
            Auth::guard('web')->logout();
            $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_role', 'admin_allowed_pages']);
            return redirect()->route('admin.login')
                ->with('error', 'Akun Anda tidak aktif atau tidak memiliki akses admin.');
        }

        $allowedPages = $user->resolvedAllowedPages();
        session([
            'admin_name'          => $user->name,
            'admin_role'          => $user->role,
            'admin_allowed_pages' => $allowedPages,
        ]);
        View::share('adminAllowedPages', $allowedPages);
        View::share('currentAdminUser', $user);

        // Enforce izin halaman per-user agar URL tidak bisa di-bypass langsung
        $routeName = $request->route()?->getName();
        $pageKey = User::pageKeyForRouteName($routeName);

        if ($pageKey !== null && !$user->canAccessPage($pageKey)) {
            if ($pageKey === 'dashboard') {
                $catalog = User::adminPermissionCatalog();
                foreach ($allowedPages as $firstKey) {
                    if (isset($catalog[$firstKey]['route']) && \Illuminate\Support\Facades\Route::has($catalog[$firstKey]['route'])) {
                        return redirect()->route($catalog[$firstKey]['route']);
                    }
                }
            }

            abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
