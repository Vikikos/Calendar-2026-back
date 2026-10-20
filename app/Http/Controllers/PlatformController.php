<?php

namespace App\Http\Controllers;

use App\Models\Platform;

class PlatformController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'data'   => Platform::all(),
        ], 200);
    }
}
