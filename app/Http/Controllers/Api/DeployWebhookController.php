<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeployWebhookController extends Controller
{
    /**
     * Otomatisasi Git Pull & Pembersihan Cache saat ada push ke GitHub.
     */
    public function deploy(Request $request)
    {
        // Kunci rahasia pengaman (bisa diset di .env sebagai DEPLOY_WEBHOOK_KEY)
        $configuredKey = env('DEPLOY_WEBHOOK_KEY', 'cwcu-pmb-auto-deploy-secret-2026');

        $providedKey = $request->input('key') 
            ?? $request->header('X-Deploy-Key') 
            ?? $request->header('X-Hub-Signature-256');

        // Validasi autentikasi webhook
        if (!$providedKey || !hash_equals($configuredKey, (string) $request->input('key', $request->header('X-Deploy-Key', '')))) {
            // Jika menggunakan GitHub Secret Signature (HMAC SHA-256)
            $githubSig = $request->header('X-Hub-Signature-256');
            $payload = $request->getContent();
            $knownSig = 'sha256=' . hash_hmac('sha256', $payload, $configuredKey);

            if (!$githubSig || !hash_equals($knownSig, $githubSig)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Unauthorized: Kunci rahasia webhook tidak cocok.'
                ], 403);
            }
        }

        $baseDir = base_path();
        $logs = [];

        // Daftar perintah yang akan dieksekusi di server
        $commands = [
            'git stash 2>&1',
            'git pull origin main 2>&1',
            'php artisan optimize:clear 2>&1',
        ];

        foreach ($commands as $cmd) {
            $cmdLine = "cd {$baseDir} && {$cmd}";
            $output = [];
            $exitCode = 0;
            exec($cmdLine, $output, $exitCode);
            $logs[] = [
                'command'   => $cmd,
                'exit_code' => $exitCode,
                'output'    => implode("\n", $output),
            ];
        }

        Log::info('Deploy Webhook executed', ['logs' => $logs]);

        return response()->json([
            'status'     => 'success',
            'message'    => 'Auto-deploy dan optimize:clear berhasil dijalankan.',
            'timestamp'  => now()->toIso8601String(),
            'execution'  => $logs,
        ]);
    }
}
