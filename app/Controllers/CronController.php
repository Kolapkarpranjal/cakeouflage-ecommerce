<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Env;
use App\Core\QueueWorker;
use App\Core\Response;
use App\Services\WhatsAppMetaApiService;
use App\Services\WhatsAppTemplateSyncService;

final class CronController
{
    public function queueProcess(): void
    {
        if (!$this->isAuthorized()) {
            Response::json(['success' => false, 'message' => 'Unauthorized cron invocation'], 401);
            return;
        }

        $maxJobs = (int)($_GET['max_jobs'] ?? 25);
        $pdo = Database::getConnection();
        $result = QueueWorker::process($pdo, $maxJobs);

        Response::json([
            'success' => true,
            'message' => 'Queue processing completed',
            'data' => $result,
        ]);
    }

    public function whatsappTemplateSync(): void
    {
        if (!$this->isAuthorized()) {
            Response::json(['success' => false, 'message' => 'Unauthorized cron invocation'], 401);
            return;
        }

        $pdo = Database::getConnection();
        $settingsStmt = $pdo->query('SELECT * FROM whatsapp_settings ORDER BY id DESC LIMIT 1');
        $settings = $settingsStmt instanceof \PDOStatement ? ($settingsStmt->fetch(\PDO::FETCH_ASSOC) ?: []) : [];
        $service = new WhatsAppTemplateSyncService(new WhatsAppMetaApiService($settings));

        try {
            $result = $service->sync($pdo, 0);
            Response::json([
                'success' => true,
                'message' => 'WhatsApp template sync completed',
                'data' => $result,
            ]);
        } catch (\Throwable $e) {
            Response::json([
                'success' => false,
                'message' => 'WhatsApp template sync failed',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    private function isAuthorized(): bool
    {
        if (PHP_SAPI === 'cli') {
            return true;
        }

        $expectedToken = trim((string)(Env::get('QUEUE_CRON_TOKEN', '') ?? ''));
        if ($expectedToken === '') {
            return false;
        }

        $queryToken = trim((string)($_GET['token'] ?? ''));
        $headerToken = trim((string)($_SERVER['HTTP_X_CRON_TOKEN'] ?? ''));
        $providedToken = $queryToken !== '' ? $queryToken : $headerToken;

        return hash_equals($expectedToken, $providedToken);
    }
}
