<?php

namespace App\Http\Controllers;

use App\Models\Session;

class PublicDownloadController extends Controller
{
    public function show(string $sessionCode)
    {
        $session = Session::where('session_code', $sessionCode)
            ->with('outputs')
            ->firstOrFail();

        $base = rtrim((string) (config('app.public_url') ?: request()->getSchemeAndHttpHost()), '/');
        $outputs = $session->outputs->map(fn ($output) => [
            'type' => $output->type,
            'url' => $base.'/storage/'.ltrim($output->file_path, '/'),
        ])->values();

        if (request()->wantsJson()) {
            return response()->json([
                'data' => [
                    'session_code' => $session->session_code,
                    'outputs' => $outputs,
                ],
            ]);
        }

        return view('download', [
            'session' => $session,
            'outputs' => $outputs,
        ]);
    }
}
