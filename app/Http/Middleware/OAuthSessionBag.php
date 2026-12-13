<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menyimpan beberapa pasang authToken/authRequest OAuth Passport di session
 * agar membuka pop-up login dari beberapa tab (mis. Claude + Gemini) atau klik ganda
 * tidak menyebabkan InvalidAuthTokenException (403).
 */
class OAuthSessionBag
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('oauth/authorize') && in_array($request->method(), ['POST', 'DELETE'], true)) {
            $reqToken = (string) $request->input('auth_token', '');
            if ($reqToken !== '' && $request->hasSession()) {
                $bag = (array) $request->session()->get('mcp_oauth_bag', []);
                if (isset($bag[$reqToken])) {
                    $request->session()->put('authToken', $reqToken);
                    $request->session()->put('authRequest', $bag[$reqToken]);
                    unset($bag[$reqToken]);
                    $request->session()->put('mcp_oauth_bag', $bag);
                }
            }
        }

        $response = $next($request);

        if ($request->is('oauth/authorize') && $request->isMethod('GET') && $request->hasSession()) {
            $tok = $request->session()->get('authToken');
            $reqObj = $request->session()->get('authRequest');
            if (is_string($tok) && $tok !== '' && is_string($reqObj) && $reqObj !== '') {
                $bag = (array) $request->session()->get('mcp_oauth_bag', []);
                $bag[$tok] = $reqObj;
                if (count($bag) > 10) {
                    $bag = array_slice($bag, -10, null, true);
                }
                $request->session()->put('mcp_oauth_bag', $bag);
            }
        }

        return $response;
    }
}
