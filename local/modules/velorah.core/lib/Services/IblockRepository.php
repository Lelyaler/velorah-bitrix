<?php

declare(strict_types=1);

namespace Velorah\Core\Services;

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Application;
use Bitrix\Main\Data\Cache;
use Bitrix\Main\Loader;
use CIBlock;
use CIBlockElement;

/**
 * D7 IBlock & Highload-Block Repository with Tagged Cache (Bitrix\Main\Data\TaggedCache).
 * Automatically invalidates cached case/service/journal lists whenever an editor modifies an IBlock in /bitrix/admin/.
 */
final class IblockRepository
{
    private const CACHE_TTL = 3600;
    private const CACHE_DIR = '/velorah/iblock';

    public function getIblockId(string $code): int
    {
        if (!Loader::includeModule('iblock')) {
            return 0;
        }
        $res = CIBlock::GetList([], ['CODE' => $code, 'CHECK_PERMISSIONS' => 'N']);
        $row = $res->Fetch();
        return $row ? (int) $row['ID'] : 0;
    }

    /**
     * Fetches Cases from 'velorah_cases' IBlock with TaggedCache + optional category/year filtering.
     *
     * @param array<string, mixed> $filters
     * @return array<int, array<string, mixed>>
     */
    public function getCases(string $lang = 'ru', array $filters = []): array
    {
        $iblockId = $this->getIblockId('velorah_cases');
        if ($iblockId <= 0) {
            return [];
        }

        $cache = Cache::createInstance();
        $cacheId = 'cases_' . $lang . '_' . md5(serialize($filters));
        $taggedCache = Application::getInstance()->getTaggedCache();

        if ($cache->initCache(self::CACHE_TTL, $cacheId, self::CACHE_DIR)) {
            $vars = $cache->getVars();
            return is_array($vars['items'] ?? null) ? $vars['items'] : [];
        }

        $items = [];
        if ($cache->startDataCache()) {
            $taggedCache->startTagCache(self::CACHE_DIR);
            $taggedCache->registerTag('iblock_id_' . $iblockId);

            $arFilter = ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'];
            if (!empty($filters['category']) && $filters['category'] !== 'all') {
                $arFilter['PROPERTY_CATEGORY'] = (string) $filters['category'];
            }
            if (!empty($filters['year']) && $filters['year'] !== 'all') {
                $arFilter['PROPERTY_YEAR'] = (string) $filters['year'];
            }

            $res = CIBlockElement::GetList(
                ['SORT' => 'ASC', 'ID' => 'ASC'],
                $arFilter,
                false,
                !empty($filters['limit']) ? ['nTopCount' => (int) $filters['limit']] : false,
                [
                    'ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'DETAIL_TEXT', 'SORT',
                    'PROPERTY_EN_NAME', 'PROPERTY_EN_PREVIEW', 'PROPERTY_EN_DETAIL',
                    'PROPERTY_CLIENT', 'PROPERTY_YEAR', 'PROPERTY_CATEGORY', 'PROPERTY_CATEGORY_LABEL_RU',
                    'PROPERTY_CATEGORY_LABEL_EN', 'PROPERTY_IMAGE', 'PROPERTY_STACK',
                    'PROPERTY_METRICS_RU', 'PROPERTY_METRICS_EN',
                    'PROPERTY_CHALLENGE_RU', 'PROPERTY_CHALLENGE_EN',
                    'PROPERTY_SOLUTION_RU', 'PROPERTY_SOLUTION_EN',
                    'PROPERTY_QUOTE_TEXT_RU', 'PROPERTY_QUOTE_TEXT_EN', 'PROPERTY_QUOTE_AUTHOR',
                ]
            );

            $prefix = $lang === 'en' ? '/en' : '';
            while ($row = $res->Fetch()) {
                $isEn = $lang === 'en';
                $metricsRaw = (string) ($isEn ? $row['PROPERTY_METRICS_EN_VALUE'] : $row['PROPERTY_METRICS_RU_VALUE']);
                $metrics = json_decode($metricsRaw, true);
                $stackRaw = (string) ($row['PROPERTY_STACK_VALUE'] ?? '');
                $stack = array_values(array_filter(array_map('trim', explode(',', $stackRaw))));

                $items[] = [
                    'id' => (int) $row['ID'],
                    'code' => (string) $row['CODE'],
                    'url' => $prefix . '/work/' . $row['CODE'] . '/',
                    'title' => (string) ($isEn && $row['PROPERTY_EN_NAME_VALUE'] ? $row['PROPERTY_EN_NAME_VALUE'] : $row['NAME']),
                    'preview' => (string) ($isEn && $row['PROPERTY_EN_PREVIEW_VALUE'] ? $row['PROPERTY_EN_PREVIEW_VALUE'] : $row['PREVIEW_TEXT']),
                    'detail' => (string) ($isEn && $row['PROPERTY_EN_DETAIL_VALUE'] ? $row['PROPERTY_EN_DETAIL_VALUE'] : $row['DETAIL_TEXT']),
                    'client' => (string) $row['PROPERTY_CLIENT_VALUE'],
                    'year' => (string) $row['PROPERTY_YEAR_VALUE'],
                    'category' => (string) $row['PROPERTY_CATEGORY_VALUE'],
                    'category_label' => (string) ($isEn ? $row['PROPERTY_CATEGORY_LABEL_EN_VALUE'] : $row['PROPERTY_CATEGORY_LABEL_RU_VALUE']),
                    'image' => (string) $row['PROPERTY_IMAGE_VALUE'],
                    'stack' => $stack,
                    'metrics' => is_array($metrics) ? $metrics : [],
                    'challenge' => (string) ($isEn ? $row['PROPERTY_CHALLENGE_EN_VALUE'] : $row['PROPERTY_CHALLENGE_RU_VALUE']),
                    'solution' => (string) ($isEn ? $row['PROPERTY_SOLUTION_EN_VALUE'] : $row['PROPERTY_SOLUTION_RU_VALUE']),
                    'quote_text' => (string) ($isEn ? $row['PROPERTY_QUOTE_TEXT_EN_VALUE'] : $row['PROPERTY_QUOTE_TEXT_RU_VALUE']),
                    'quote_author' => (string) $row['PROPERTY_QUOTE_AUTHOR_VALUE'],
                ];
            }

            $taggedCache->endTagCache();
            $cache->endDataCache(['items' => $items]);
        }

        return $items;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getCaseByCode(string $code, string $lang = 'ru'): ?array
    {
        foreach ($this->getCases($lang) as $case) {
            if ($case['code'] === $code) {
                return $case;
            }
        }
        return null;
    }

    /**
     * Fetches Services from 'velorah_services' IBlock with TaggedCache.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getServices(string $lang = 'ru'): array
    {
        $iblockId = $this->getIblockId('velorah_services');
        if ($iblockId <= 0) {
            return [];
        }

        $cache = Cache::createInstance();
        $cacheId = 'services_' . $lang;
        $taggedCache = Application::getInstance()->getTaggedCache();

        if ($cache->initCache(self::CACHE_TTL, $cacheId, self::CACHE_DIR)) {
            $vars = $cache->getVars();
            return is_array($vars['items'] ?? null) ? $vars['items'] : [];
        }

        $items = [];
        if ($cache->startDataCache()) {
            $taggedCache->startTagCache(self::CACHE_DIR);
            $taggedCache->registerTag('iblock_id_' . $iblockId);

            $res = CIBlockElement::GetList(
                ['SORT' => 'ASC', 'ID' => 'ASC'],
                ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'],
                false,
                false,
                [
                    'ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'DETAIL_TEXT',
                    'PROPERTY_EN_NAME', 'PROPERTY_EN_PREVIEW', 'PROPERTY_EN_DETAIL',
                    'PROPERTY_TIMELINE_RU', 'PROPERTY_TIMELINE_EN', 'PROPERTY_PRICE_FROM',
                    'PROPERTY_DELIVERABLES_RU', 'PROPERTY_DELIVERABLES_EN', 'PROPERTY_RELATED_CAT',
                ]
            );

            $prefix = $lang === 'en' ? '/en' : '';
            while ($row = $res->Fetch()) {
                $isEn = $lang === 'en';
                $delRaw = (string) ($isEn ? $row['PROPERTY_DELIVERABLES_EN_VALUE'] : $row['PROPERTY_DELIVERABLES_RU_VALUE']);
                $deliverables = json_decode($delRaw, true);

                $items[] = [
                    'id' => (int) $row['ID'],
                    'code' => (string) $row['CODE'],
                    'url' => $prefix . '/services/' . $row['CODE'] . '/',
                    'title' => (string) ($isEn && $row['PROPERTY_EN_NAME_VALUE'] ? $row['PROPERTY_EN_NAME_VALUE'] : $row['NAME']),
                    'preview' => (string) ($isEn && $row['PROPERTY_EN_PREVIEW_VALUE'] ? $row['PROPERTY_EN_PREVIEW_VALUE'] : $row['PREVIEW_TEXT']),
                    'detail' => (string) ($isEn && $row['PROPERTY_EN_DETAIL_VALUE'] ? $row['PROPERTY_EN_DETAIL_VALUE'] : $row['DETAIL_TEXT']),
                    'timeline' => (string) ($isEn ? $row['PROPERTY_TIMELINE_EN_VALUE'] : $row['PROPERTY_TIMELINE_RU_VALUE']),
                    'price_from' => (int) $row['PROPERTY_PRICE_FROM_VALUE'],
                    'deliverables' => is_array($deliverables) ? $deliverables : [],
                    'related_category' => (string) $row['PROPERTY_RELATED_CAT_VALUE'],
                ];
            }

            $taggedCache->endTagCache();
            $cache->endDataCache(['items' => $items]);
        }

        return $items;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getServiceByCode(string $code, string $lang = 'ru'): ?array
    {
        foreach ($this->getServices($lang) as $srv) {
            if ($srv['code'] === $code) {
                return $srv;
            }
        }
        return null;
    }

    /**
     * Fetches Journal articles from 'velorah_journal' IBlock with TaggedCache.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getJournal(string $lang = 'ru', int $limit = 0): array
    {
        $iblockId = $this->getIblockId('velorah_journal');
        if ($iblockId <= 0) {
            return [];
        }

        $cache = Cache::createInstance();
        $cacheId = 'journal_' . $lang . '_' . $limit;
        $taggedCache = Application::getInstance()->getTaggedCache();

        if ($cache->initCache(self::CACHE_TTL, $cacheId, self::CACHE_DIR)) {
            $vars = $cache->getVars();
            return is_array($vars['items'] ?? null) ? $vars['items'] : [];
        }

        $items = [];
        if ($cache->startDataCache()) {
            $taggedCache->startTagCache(self::CACHE_DIR);
            $taggedCache->registerTag('iblock_id_' . $iblockId);

            $res = CIBlockElement::GetList(
                ['SORT' => 'ASC', 'ID' => 'ASC'],
                ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'],
                false,
                $limit > 0 ? ['nTopCount' => $limit] : false,
                [
                    'ID', 'CODE', 'NAME', 'PREVIEW_TEXT', 'DETAIL_TEXT',
                    'PROPERTY_EN_NAME', 'PROPERTY_EN_PREVIEW', 'PROPERTY_EN_DETAIL',
                    'PROPERTY_TAG_RU', 'PROPERTY_TAG_EN', 'PROPERTY_AUTHOR',
                    'PROPERTY_READ_TIME_RU', 'PROPERTY_READ_TIME_EN', 'PROPERTY_PUB_DATE', 'PROPERTY_IMAGE',
                ]
            );

            $prefix = $lang === 'en' ? '/en' : '';
            while ($row = $res->Fetch()) {
                $isEn = $lang === 'en';
                $items[] = [
                    'id' => (int) $row['ID'],
                    'code' => (string) $row['CODE'],
                    'url' => $prefix . '/journal/' . $row['CODE'] . '/',
                    'title' => (string) ($isEn && $row['PROPERTY_EN_NAME_VALUE'] ? $row['PROPERTY_EN_NAME_VALUE'] : $row['NAME']),
                    'preview' => (string) ($isEn && $row['PROPERTY_EN_PREVIEW_VALUE'] ? $row['PROPERTY_EN_PREVIEW_VALUE'] : $row['PREVIEW_TEXT']),
                    'detail' => (string) ($isEn && $row['PROPERTY_EN_DETAIL_VALUE'] ? $row['PROPERTY_EN_DETAIL_VALUE'] : $row['DETAIL_TEXT']),
                    'tag' => (string) ($isEn ? $row['PROPERTY_TAG_EN_VALUE'] : $row['PROPERTY_TAG_RU_VALUE']),
                    'author' => (string) $row['PROPERTY_AUTHOR_VALUE'],
                    'read_time' => (string) ($isEn ? $row['PROPERTY_READ_TIME_EN_VALUE'] : $row['PROPERTY_READ_TIME_RU_VALUE']),
                    'date' => (string) $row['PROPERTY_PUB_DATE_VALUE'],
                    'image' => (string) $row['PROPERTY_IMAGE_VALUE'],
                ];
            }

            $taggedCache->endTagCache();
            $cache->endDataCache(['items' => $items]);
        }

        return $items;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getArticleByCode(string $code, string $lang = 'ru'): ?array
    {
        foreach ($this->getJournal($lang) as $article) {
            if ($article['code'] === $code) {
                return $article;
            }
        }
        return null;
    }

    /**
     * Fetches Studio Awards from 'velorah_awards' IBlock.
     *
     * @return array<int, array<string, string>>
     */
    public function getAwards(string $lang = 'ru'): array
    {
        $iblockId = $this->getIblockId('velorah_awards');
        if ($iblockId <= 0) {
            return [];
        }

        $items = [];
        $res = CIBlockElement::GetList(
            ['SORT' => 'ASC'],
            ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'],
            false,
            false,
            ['ID', 'NAME', 'PROPERTY_PROJECT', 'PROPERTY_YEAR', 'PROPERTY_ORG']
        );
        while ($row = $res->Fetch()) {
            $items[] = [
                'title' => (string) $row['NAME'],
                'project' => (string) $row['PROPERTY_PROJECT_VALUE'],
                'year' => (string) $row['PROPERTY_YEAR_VALUE'],
                'org' => (string) $row['PROPERTY_ORG_VALUE'],
            ];
        }
        return $items;
    }

    /**
     * Fetches Technologies directory from Highload Block 'VelorahTechnologies' via D7 ORM.
     *
     * @return array<int, array<string, string>>
     */
    public function getTechnologies(): array
    {
        if (!Loader::includeModule('highloadblock')) {
            return [];
        }
        $hlblock = HighloadBlockTable::getList(['filter' => ['=NAME' => 'VelorahTechnologies']])->fetch();
        if (!$hlblock) {
            return [];
        }
        $entity = HighloadBlockTable::compileEntity($hlblock);
        $dataClass = $entity->getDataClass();
        $rows = $dataClass::getList(['order' => ['ID' => 'ASC']])->fetchAll();

        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'xml_id' => (string) ($r['UF_XML_ID'] ?? ''),
                'name' => (string) ($r['UF_NAME'] ?? ''),
                'category' => (string) ($r['UF_CATEGORY'] ?? ''),
                'description' => (string) ($r['UF_DESCRIPTION'] ?? ''),
            ];
        }
        return $out;
    }
}
