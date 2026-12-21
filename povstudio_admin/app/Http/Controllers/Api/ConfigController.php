<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    public function index(Request $request)
    {
        $public = rtrim((string) (config('app.public_url') ?: $request->getSchemeAndHttpHost()), '/');

        return response()->json([
            'data' => [
                'public_base_url' => $public,
                'download_url_template' => $public.'/download/{session_code}',
            ],
        ]);
    }
}
