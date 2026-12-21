<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Jobs\RenderOutputJob;
use App\Models\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OutputController extends Controller
{
    public function render(Request $request, Session $session)
    {
        $actual = $session->selectedPhotos()->count();
        if ($actual < 1) {
            return response()->json([
                'message' => 'Belum ada foto yang diambil.',
            ], 422);
        }

        $session->update(['status' => 'rendering']);

        try {
            RenderOutputJob::dispatchSync($session);
        } catch (\Throwable $e) {
            Log::error("Render gagal untuk sesi {$session->id}: {$e->getMessage()}");
            $session->update(['status' => 'reviewing']);

            return response()->json(['message' => 'Render gagal: '.$e->getMessage()], 500);
        }

        if (! $session->fresh()->outputs()->exists()) {
            $session->update(['status' => 'reviewing']);

            return response()->json(['message' => 'Render gagal: output tidak dihasilkan.'], 500);
        }

        return response()->json([
            'message' => 'Render selesai.',
            'download_url' => $session->downloadUrl(),
        ], 200);
    }

    public function index(Request $request, Session $session)
    {
        return response()->json([
            'data' => $session->outputs,
            'download_url' => $session->downloadUrl(),
        ]);
    }
}