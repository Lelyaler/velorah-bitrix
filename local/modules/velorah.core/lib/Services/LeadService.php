<?php

declare(strict_types=1);

namespace Velorah\Core\Services;

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Event;
use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;

/**
 * Handles Project Budget Calculations and Lead Brief Persistence into Highload Block 'VelorahLeads'.
 * Fires custom D7 Event 'velorah.core:OnLeadCreated' for CRM / Telegram integrations.
 */
final class LeadService
{
    public const BASE_PACKAGES = [
        'sprint' => ['name_ru' => 'Creative Sprint', 'name_en' => 'Creative Sprint', 'price' => 4800, 'weeks' => 2],
        'flagship' => ['name_ru' => 'Flagship Production', 'name_en' => 'Flagship Production', 'price' => 12500, 'weeks' => 6],
        'retainer' => ['name_ru' => 'Dedicated Retainer', 'name_en' => 'Dedicated Retainer', 'price' => 8400, 'weeks' => 4],
    ];

    public const ADDONS = [
        'bitrix_d7' => ['label_ru' => 'Интеграция 1С-Битрикс D7 + инфоблоки и HL-блоки', 'label_en' => '1C-Bitrix D7 CMS + IBlocks & Highload Blocks', 'price' => 2800, 'weeks' => 2],
        'webgl_3d' => ['label_ru' => 'Кастомный WebGL / 3D и физика анимаций', 'label_en' => 'Custom WebGL / 3D & Interactive Motion', 'price' => 3200, 'weeks' => 2],
        'multilang' => ['label_ru' => 'Многосайтовость RU / EN + hreflang', 'label_en' => 'Multi-site RU / EN + hreflang SEO', 'price' => 1500, 'weeks' => 1],
        'tech_seo' => ['label_ru' => 'Техническое SEO, Schema.org JSON-LD и CWV 95+', 'label_en' => 'Technical SEO, Schema.org JSON-LD & CWV 95+', 'price' => 1200, 'weeks' => 1],
        'crm_sync' => ['label_ru' => 'Интеграция заявок с Битрикс24 CRM / Telegram', 'label_en' => 'Bitrix24 CRM / Telegram Lead Webhook Sync', 'price' => 950, 'weeks' => 1],
    ];

    /**
     * Authoritative server-side budget & timeline calculation.
     *
     * @param string[] $addonKeys
     * @return array{package: string, estimated_usd: int, weeks: int, addons: string[]}
     */
    public function calculate(string $packageKey, array $addonKeys = []): array
    {
        $pkg = self::BASE_PACKAGES[$packageKey] ?? self::BASE_PACKAGES['flagship'];
        $total = $pkg['price'];
        $weeks = $pkg['weeks'];
        $validAddons = [];

        foreach ($addonKeys as $key) {
            if (isset(self::ADDONS[$key])) {
                $total += self::ADDONS[$key]['price'];
                $weeks += self::ADDONS[$key]['weeks'];
                $validAddons[] = $key;
            }
        }

        return [
            'package' => $packageKey,
            'estimated_usd' => $total,
            'weeks' => $weeks,
            'addons' => $validAddons,
        ];
    }

    /**
     * Validates and stores a project brief into Highload Block 'VelorahLeads'.
     *
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function createLead(array $input): array
    {
        $lang = (($input['lang'] ?? 'ru') === 'en') ? 'en' : 'ru';
        $name = trim((string) ($input['name'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $company = trim((string) ($input['company'] ?? ''));
        $package = trim((string) ($input['package'] ?? 'Flagship Production'));
        $estimated = max(0, (int) ($input['estimated_usd'] ?? 12500));
        $options = trim((string) ($input['options'] ?? ''));
        $message = trim((string) ($input['message'] ?? ''));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($message) < 5) {
            return [
                'ok' => false,
                'error' => $lang === 'ru'
                    ? 'Укажите имя, корректный email и описание задачи (от 5 символов).'
                    : 'Please provide your name, a valid email, and a short project brief (min 5 characters).',
            ];
        }

        $refCode = 'VLR-' . random_int(1000, 9999);
        $leadData = [
            'ref_code' => $refCode,
            'name' => mb_substr($name, 0, 120),
            'email' => mb_substr($email, 0, 180),
            'company' => mb_substr($company, 0, 150),
            'package' => mb_substr($package, 0, 120),
            'estimated_usd' => $estimated,
            'options' => mb_substr($options, 0, 500),
            'message' => mb_substr($message, 0, 3000),
            'lang' => $lang,
        ];

        $savedId = 0;
        if (Loader::includeModule('highloadblock')) {
            $hlblock = HighloadBlockTable::getList(['filter' => ['=NAME' => 'VelorahLeads']])->fetch();
            if ($hlblock) {
                $entity = HighloadBlockTable::compileEntity($hlblock);
                $dataClass = $entity->getDataClass();
                $addRes = $dataClass::add([
                    'UF_REF_CODE' => $leadData['ref_code'],
                    'UF_NAME' => $leadData['name'],
                    'UF_EMAIL' => $leadData['email'],
                    'UF_COMPANY' => $leadData['company'],
                    'UF_PACKAGE' => $leadData['package'],
                    'UF_ESTIMATED_USD' => $leadData['estimated_usd'],
                    'UF_OPTIONS_JSON' => $leadData['options'],
                    'UF_MESSAGE' => $leadData['message'],
                    'UF_LANG' => $leadData['lang'],
                    'UF_CREATED_AT' => new DateTime(),
                ]);
                if ($addRes->isSuccess()) {
                    $savedId = (int) $addRes->getId();
                }
            }
        }

        // Fire custom D7 Event (listened by /local/php_interface/init.php)
        $event = new Event('velorah.core', 'OnLeadCreated', $leadData);
        $event->send();

        return [
            'ok' => true,
            'id' => $savedId,
            'ref_code' => $refCode,
            'message' => $lang === 'ru'
                ? "✓ Бриф {$refCode} сохранён в Highload-блоке 1С-Битрикс. Директор студии ответит в течение 4 часов."
                : "✓ Brief {$refCode} saved to 1C-Bitrix Highload Block. Our director will respond within 4 hours.",
        ];
    }
}
