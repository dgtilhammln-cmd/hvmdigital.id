<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Exceptions\AuthenticationException as PassportAuthException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Autentikasi endpoint Remote MCP (/mcp) menggunakan salah satu dari:
 * 1. OAuth 2.1 Access Token (Laravel Passport dari pop-up login Claude, terikat ke user & role).
 * 2. Static Bearer Token (MCP_SECRET_TOKEN di .env) untuk backward compatibility admin/script.
 */
class McpBearerAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $providedToken = $request->bearerToken() ?: (string) $request->header('X-MCP-Token', '');

        if ($providedToken !== '') {
            // 1. Prioritas: Cek OAuth 2.1 Bearer Token milik user (Passport)
            $oauthUser = null;
            try {
                $oauthUser = Auth::guard('api')->user();
            } catch (PassportAuthException|\Throwable) {
                $oauthUser = null;
            }

            if ($oauthUser !== null) {
                if (method_exists($oauthUser, 'tokenCan') && !$oauthUser->tokenCan('mcp:use')) {
                    return response()->json([
                        'jsonrpc' => '2.0',
                        'error'   => [
                            'code'    => -32003,
                            'message' => 'Forbidden: OAuth token does not include mcp:use scope.',
                        ],
                    ], 403);
                }

                if (!method_exists($oauthUser, 'isAdmin') || !$oauthUser->isAdmin()) {
                    return response()->json([
                        'jsonrpc' => '2.0',
                        'error'   => [
                            'code'    => -32003,
                            'message' => 'Forbidden: akun Anda tidak memiliki akses editorial MCP.',
                        ],
                    ], 403);
                }

                Auth::setUser($oauthUser);
                $request->attributes->set('mcp_user', $oauthUser);
                $request->attributes->set('mcp_auth_mode', 'oauth');

                $response = $next($request);
                $response->headers->set('Cache-Control', 'no-store, private');
                return $response;
            }

            // 2. Fallback: Static Bearer Token di .env (khusus owner/admin)
            $expectedToken = (string) config('mcp.secret_token', '');
            if ($expectedToken !== '' && hash_equals($expectedToken, $providedToken)) {
                $request->attributes->set('mcp_auth_mode', 'static_token');

                $response = $next($request);
                $response->headers->set('Cache-Control', 'no-store, private');
                return $response;
            }
        }

        // Return 401 agar AddWwwAuthenticateHeader memicu OAuth pop-up login di Claude
        return response()->json([
            'jsonrpc' => '2.0',
            'error'   => [
                'code'    => -32001,
                'message' => 'Unauthorized: login via OAuth atau kirim Bearer token yang valid.',
            ],
        ], 401);
    }
}
