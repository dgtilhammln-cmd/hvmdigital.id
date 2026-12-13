<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Validasi Bearer Token (MCP_SECRET_TOKEN) untuk endpoint Remote MCP Server.
 */
class McpBearerAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedToken = (string) config('mcp.secret_token', '');

        if ($expectedToken === '') {
            return response()->json([
                'jsonrpc' => '2.0',
                'error'   => [
                    'code'    => -32000,
                    'message' => 'MCP server is not configured: MCP_SECRET_TOKEN is missing.',
                ],
            ], 503);
        }

        $providedToken = $request->bearerToken() ?: (string) $request->header('X-MCP-Token', '');

        if ($providedToken === '' || !hash_equals($expectedToken, $providedToken)) {
            return response()->json([
                'jsonrpc' => '2.0',
                'error'   => [
                    'code'    => -32001,
                    'message' => 'Unauthorized: missing or invalid Bearer token.',
                ],
            ], 401);
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
