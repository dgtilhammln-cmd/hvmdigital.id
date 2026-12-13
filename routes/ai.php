<?php

use App\Mcp\Servers\BlogServer;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Facades\Mcp;

Route::middleware('mcp.auth')->group(function (): void {
    Mcp::web('/mcp', BlogServer::class);
});
