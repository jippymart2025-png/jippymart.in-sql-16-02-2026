<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CacheController extends Controller
{
    /**
     * Simple API endpoint to clear cached reference data in live.
     *
     * Usage (POST):
     *   /api/cache/clear
     */
    public function clear(Request $request): JsonResponse
    {
        // Clear application cache
        Cache::flush();

        return response()->json([
            'success' => true,
            'message' => 'Cache cleared successfully',
        ]);
    }
}

