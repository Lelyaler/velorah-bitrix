<?php

declare(strict_types=1);

/**
 * /local/php_interface/init.php
 * PSR-4 autoloading for custom D7 module velorah.core + EventManager hooks.
 */

use Bitrix\Main\Event;
use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;

spl_autoload_register(static function (string $class): void {
    $prefix = 'Velorah\\Core\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = $_SERVER['DOCUMENT_ROOT'] . '/local/modules/velorah.core/lib/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

// Register custom D7 event listener: OnLeadCreated (ready for Bitrix24 CRM / Telegram webhook)
if (class_exists(EventManager::class)) {
    EventManager::getInstance()->addEventHandler(
        'velorah.core',
        'OnLeadCreated',
        static function (Event $event): void {
            $lead = $event->getParameters();
            $logDir = $_SERVER['DOCUMENT_ROOT'] . '/upload/velorah_logs';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0775, true);
            }
            $entry = sprintf(
                "[%s] NEW LEAD %s | %s (%s) | Package: %s | Est: $%d\n",
                date('Y-m-d H:i:s'),
                (string) ($lead['ref_code'] ?? ''),
                (string) ($lead['name'] ?? ''),
                (string) ($lead['email'] ?? ''),
                (string) ($lead['package'] ?? ''),
                (int) ($lead['estimated_usd'] ?? 0)
            );
            @file_put_contents($logDir . '/leads.log', $entry, FILE_APPEND | LOCK_EX);

            // Optional Bitrix24 CRM webhook integration when BITRIX24_WEBHOOK_URL env is set
            $webhookUrl = getenv('BITRIX24_WEBHOOK_URL');
            if (is_string($webhookUrl) && str_starts_with($webhookUrl, 'https://')) {
                $payload = http_build_query([
                    'fields' => [
                        'TITLE' => 'VELORAH Brief ' . ($lead['ref_code'] ?? '') . ' — ' . ($lead['package'] ?? 'Project'),
                        'NAME' => (string) ($lead['name'] ?? ''),
                        'COMPANY_TITLE' => (string) ($lead['company'] ?? ''),
                        'OPPORTUNITY' => (int) ($lead['estimated_usd'] ?? 0),
                        'CURRENCY_ID' => 'USD',
                        'EMAIL' => [['VALUE' => (string) ($lead['email'] ?? ''), 'VALUE_TYPE' => 'WORK']],
                        'COMMENTS' => (string) ($lead['message'] ?? ''),
                    ],
                ]);
                $ctx = stream_context_create([
                    'http' => [
                        'method' => 'POST',
                        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                        'content' => $payload,
                        'timeout' => 3,
                    ],
                ]);
                @file_get_contents(rtrim($webhookUrl, '/') . '/crm.lead.add.json', false, $ctx);
            }
        }
    );
}
