<?php

use App\Mcp\Servers\BlogServer;
use Laravel\Mcp\Facades\Mcp;

// Endpoint OAuth 2.1 Discovery & Dynamic Client Registration untuk pop-up login Claude
Mcp::oauthRoutes();

// Daftarkan middleware mcp.auth SETELAH AddWwwAuthenticateHeader milik laravel/mcp
// agar response 401 otomatis membawa header WWW-Authenticate resource_metadata
Mcp::web('/mcp', BlogServer::class)->middleware('mcp.auth');
