<?php
/**
 * Idempotent 1C-Bitrix D7 Seeder for VELORAH Digital Atelier (RU s1 + EN s2).
 * Creates:
 * - Multi-site s1 (RU '/') and s2 (EN '/en/') bound to /local/templates/velorah/
 * - IBlock Type 'velorah_content' + 4 IBlocks (Cases, Services, Journal, Awards)
 * - 2 Highload Blocks (VelorahTechnologies, VelorahLeads) + User Fields
 * - Sample content across all blocks (6 Cases, 4 Services, 4 Articles, 5 Awards, 8 Techs, 1 Lead)
 */
declare(strict_types=1);

$_SERVER['DOCUMENT_ROOT'] = '/var/www/html';
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('BX_NO_ACCELERATOR_RESET', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Type\DateTime;

Loader::includeModule('iblock');
if (!ModuleManager::isModuleInstalled('highloadblock')) {
    $hlMod = CModule::CreateModuleObject('highloadblock');
    if ($hlMod) {
        $hlMod->InstallDB();
        $hlMod->InstallEvents();
        $hlMod->InstallFiles();
    }
}
Loader::includeModule('highloadblock');

// 0. Ensure Admin User ('admin' / 'AdminVelorah!2026') exists
$adminUser = CUser::GetByLogin('admin')->Fetch();
if (!$adminUser) {
    $u = new CUser();
    $uid = $u->Add([
        'LOGIN' => 'admin',
        'EMAIL' => 'admin@velorah.studio',
        'NAME' => 'Valeriya',
        'LAST_NAME' => 'Cherniavskaya',
        'ACTIVE' => 'Y',
        'LID' => 's1',
        'GROUP_ID' => [1, 2],
        'PASSWORD' => 'AdminVelorah!2026',
        'CONFIRM_PASSWORD' => 'AdminVelorah!2026',
    ]);
    echo $uid ? "[seed-bitrix] Created admin user (ID={$uid}, login=admin).\n" : "[seed-bitrix] Admin create error: {$u->LAST_ERROR}\n";
}

// 1. Configure Multi-site: s1 (RU '/') and s2 (EN '/en/') + bind template 'velorah'
$siteObj = new CSite();
$s1 = CSite::GetByID('s1')->Fetch();
if ($s1) {
    $siteObj->Update('s1', [
        'NAME' => 'VELORAH (RU)',
        'SITE_NAME' => 'VELORAH Digital Atelier',
        'DIR' => '/',
        'ACTIVE' => 'Y',
        'DEF' => 'Y',
        'LANGUAGE_ID' => 'ru',
        'CULTURE_ID' => $s1['CULTURE_ID'],
        'TEMPLATE' => [['TEMPLATE' => 'velorah', 'SORT' => 1, 'CONDITION' => '']],
    ]);
}

$s2 = CSite::GetByID('s2')->Fetch();
$enLang = CLanguage::GetByID('en')->Fetch();
if (!$s2) {
    $siteObj->Add([
        'LID' => 's2',
        'NAME' => 'VELORAH (EN)',
        'SITE_NAME' => 'VELORAH Digital Atelier',
        'DIR' => '/en/',
        'ACTIVE' => 'Y',
        'DEF' => 'N',
        'SORT' => 200,
        'LANGUAGE_ID' => $enLang ? 'en' : 'ru',
        'CULTURE_ID' => $s1 ? $s1['CULTURE_ID'] : 1,
        'TEMPLATE' => [['TEMPLATE' => 'velorah', 'SORT' => 1, 'CONDITION' => '']],
    ]);
} else {
    $siteObj->Update('s2', [
        'NAME' => 'VELORAH (EN)',
        'DIR' => '/en/',
        'ACTIVE' => 'Y',
        'TEMPLATE' => [['TEMPLATE' => 'velorah', 'SORT' => 1, 'CONDITION' => '']],
    ]);
}
echo "[seed-bitrix] Multi-site s1 (RU) & s2 (EN) configured with template 'velorah'.\n";

// 2. IBlock Type 'velorah_content'
$ibType = CIBlockType::GetByID('velorah_content')->Fetch();
if (!$ibType) {
    $obType = new CIBlockType();
    $obType->Add([
        'ID' => 'velorah_content',
        'SECTIONS' => 'Y',
        'IN_RSS' => 'N',
        'SORT' => 100,
        'LANG' => [
            'ru' => ['NAME' => 'VELORAH Контент', 'SECTION_NAME' => 'Разделы', 'ELEMENT_NAME' => 'Элементы'],
            'en' => ['NAME' => 'VELORAH Content', 'SECTION_NAME' => 'Sections', 'ELEMENT_NAME' => 'Elements'],
        ],
    ]);
}

$ensureIblock = static function (string $code, string $name, string $listUrl, string $detailUrl, array $props): int {
    $existing = CIBlock::GetList([], ['CODE' => $code, 'CHECK_PERMISSIONS' => 'N'])->Fetch();
    if ($existing) {
        $ibId = (int) $existing['ID'];
    } else {
        $ib = new CIBlock();
        $ibId = (int) $ib->Add([
            'ACTIVE' => 'Y',
            'NAME' => $name,
            'CODE' => $code,
            'IBLOCK_TYPE_ID' => 'velorah_content',
            'SITE_ID' => ['s1', 's2'],
            'LIST_PAGE_URL' => $listUrl,
            'DETAIL_PAGE_URL' => $detailUrl,
            'GROUP_ID' => ['2' => 'R'],
            'VERSION' => 2,
        ]);
    }

    $ibp = new CIBlockProperty();
    foreach ($props as $pCode => $pName) {
        $existsProp = CIBlockProperty::GetList([], ['IBLOCK_ID' => $ibId, 'CODE' => $pCode])->Fetch();
        if (!$existsProp) {
            $ibp->Add([
                'IBLOCK_ID' => $ibId,
                'NAME' => $pName,
                'CODE' => $pCode,
                'ACTIVE' => 'Y',
                'PROPERTY_TYPE' => 'S',
                'ROW_COUNT' => 3,
                'COL_COUNT' => 60,
            ]);
        }
    }
    return $ibId;
};

$upsertElement = static function (int $ibId, string $code, array $fields, array $props): int {
    $el = new CIBlockElement();
    $existing = CIBlockElement::GetList([], ['IBLOCK_ID' => $ibId, 'CODE' => $code], false, false, ['ID'])->Fetch();
    $data = array_merge($fields, [
        'IBLOCK_ID' => $ibId,
        'CODE' => $code,
        'ACTIVE' => 'Y',
        'PROPERTY_VALUES' => $props,
    ]);
    if ($existing) {
        $el->Update((int) $existing['ID'], $data);
        CIBlockElement::SetPropertyValuesEx((int) $existing['ID'], $ibId, $props);
        return (int) $existing['ID'];
    }
    return (int) $el->Add($data);
};

// 3. IBlock 1: Cases ('velorah_cases') — 6 rich projects
$casesIbId = $ensureIblock('velorah_cases', 'Кейсы / Selected Work', '#SITE_DIR#work/', '#SITE_DIR#work/#ELEMENT_CODE#/', [
    'EN_NAME' => 'Title (EN)',
    'EN_PREVIEW' => 'Preview (EN)',
    'EN_DETAIL' => 'Detail (EN)',
    'CLIENT' => 'Client',
    'YEAR' => 'Year',
    'CATEGORY' => 'Category Code',
    'CATEGORY_LABEL_RU' => 'Category Label (RU)',
    'CATEGORY_LABEL_EN' => 'Category Label (EN)',
    'IMAGE' => 'Cover Image URL',
    'STACK' => 'Tech Stack (comma-separated)',
    'METRICS_RU' => 'Metrics JSON (RU)',
    'METRICS_EN' => 'Metrics JSON (EN)',
    'CHALLENGE_RU' => 'Challenge (RU)',
    'CHALLENGE_EN' => 'Challenge (EN)',
    'SOLUTION_RU' => 'Solution (RU)',
    'SOLUTION_EN' => 'Solution (EN)',
    'QUOTE_TEXT_RU' => 'Client Quote (RU)',
    'QUOTE_TEXT_EN' => 'Client Quote (EN)',
    'QUOTE_AUTHOR' => 'Quote Author',
]);

$casesData = [
    [
        'code' => 'monolith-horology',
        'sort' => 10,
        'name_ru' => 'Механическая точность и цифровая экспозиция часового дома',
        'name_en' => 'Mechanical precision meets sculptural digital exhibition',
        'preview_ru' => 'Флагманский интерактивный сайт для швейцарской мануфактуры с 3D-разбором калибра и записью в бутики.',
        'preview_en' => 'Interactive flagship for a Swiss watchmaker featuring real-time caliber exploration and boutique appointments.',
        'client' => 'Monolith Horology',
        'year' => '2026',
        'category' => 'web-3d',
        'cat_ru' => 'Web 3D и моушн',
        'cat_en' => 'Web Experience / 3D',
        'image' => '/local/templates/velorah/images/monolith-horology.jpg',
        'stack' => '1C-Bitrix D7, WebGL / Three.js, PHP 8.2, TaggedCache, GSAP, Technical SEO',
        'metrics_ru' => [['value' => '+64%', 'label' => 'Записей в бутики'], ['value' => '0.9s', 'label' => 'Mobile LCP'], ['value' => '99/100', 'label' => 'Lighthouse'], ['value' => 'SOTY', 'label' => 'Awwwards Nominee']],
        'metrics_en' => [['value' => '+64%', 'label' => 'Boutique Appointments'], ['value' => '0.9s', 'label' => 'Mobile LCP'], ['value' => '99/100', 'label' => 'Lighthouse'], ['value' => 'SOTY', 'label' => 'Awwwards Nominee']],
        'challenge_ru' => '<p>Швейцарскому часовому дому требовалось передать тактильность ручной механики в браузере, не потеряв скорость загрузки на мобильных устройствах и SEO-видимость в Европе и СНГ.</p>',
        'challenge_en' => '<p>A Geneva horology house needed to convey tactile mechanical craftsmanship online without sacrificing mobile Core Web Vitals or international search rankings.</p>',
        'solution_ru' => '<p>Спроектировали кастомную архитектуру на 1С-Битрикс D7: все коллекции управляются через инфоблоки и Highload-блоки характеристик с тегированным кешем, а 3D-канвас подгружается лениво после первого рендера.</p>',
        'solution_en' => '<p>We built a clean 1C-Bitrix D7 platform where collections and caliber specs live in IBlocks and Highload Blocks with TaggedCache, paired with lazy-loaded WebGL shaders.</p>',
        'quote_ru' => 'Velorah соединили швейцарскую точность дизайна с инженерной скоростью, которой мы не видели у классических агентств.',
        'quote_en' => 'Velorah delivered watchmaker-grade visual precision with engineering speed we had never seen from traditional agencies.',
        'quote_author' => 'Laurent Mercier, CEO at Monolith Horology',
    ],
    [
        'code' => 'aura-acoustics',
        'sort' => 20,
        'name_ru' => 'Тактильная e-commerce витрина для студийной акустики',
        'name_en' => 'A tactile sensory storefront for studio-grade acoustic instruments',
        'preview_ru' => 'Интернет-витрина премиальных наушников и усилителей с мгновенной AJAX-фильтрацией и Web Audio превью.',
        'preview_en' => 'Sensory e-commerce flagship for audiophile monitors featuring instant AJAX filtering and Web Audio previews.',
        'client' => 'Aura Acoustics',
        'year' => '2026',
        'category' => 'ecommerce',
        'cat_ru' => 'E-Commerce',
        'cat_en' => 'E-Commerce / Spatial',
        'image' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?q=85&w=1400&auto=format&fit=crop',
        'stack' => '1C-Bitrix D7, D7 AJAX Controllers, Highload Blocks, Web Audio API, Schema.org',
        'metrics_ru' => [['value' => '+41%', 'label' => 'Конверсия каталога'], ['value' => '140ms', 'label' => 'Отклик AJAX-фильтра'], ['value' => '2.1x', 'label' => 'Время на сайте'], ['value' => 'FWA', 'label' => 'FWA of the Month']],
        'metrics_en' => [['value' => '+41%', 'label' => 'Catalog Conversion'], ['value' => '140ms', 'label' => 'AJAX Filter Latency'], ['value' => '2.1x', 'label' => 'Session Duration'], ['value' => 'FWA', 'label' => 'FWA of the Month']],
        'challenge_ru' => '<p>Старая витрина теряла мобильный трафик из-за тяжёлых скриптов фильтрации (TTFB > 1.4s) и отсутствия микроразметки товаров для поисковой выдачи.</p>',
        'challenge_en' => '<p>The legacy storefront lost mobile shoppers due to sluggish filtering (TTFB > 1.4s) and missing structured product markup.</p>',
        'solution_ru' => '<p>Реализовали D7 AJAX-контроллеры фильтрации каталога, справочники характеристик в Highload-блоках и автоматическую генерацию Schema.org JSON-LD.</p>',
        'solution_en' => '<p>Engineered native D7 AJAX controllers for instant catalog filtering, Highload-backed spec dictionaries, and automated Schema.org JSON-LD.</p>',
        'quote_ru' => 'Фильтр каталога работает мгновенно, а органический трафик вырос на треть уже через два месяца.',
        'quote_en' => 'Catalog filtering feels instantaneous and organic search revenue grew over 30% within two months.',
        'quote_author' => 'Freja Lindholm, Head of Digital at Aura Acoustics',
    ],
    [
        'code' => 'cortex-mobility',
        'sort' => 30,
        'name_ru' => 'Цифровая бренд-система для автономного транспорта будущего',
        'name_en' => 'Defining the next era of high-speed autonomous public transit',
        'preview_ru' => 'Многоязычная корпоративная платформа и интерактивный конфигуратор маршрутов для европейского стартапа.',
        'preview_en' => 'Multilingual corporate flagship and interactive transit configurator for a European mobility pioneer.',
        'client' => 'Cortex Mobility',
        'year' => '2025',
        'category' => 'brand',
        'cat_ru' => 'Бренд-системы',
        'cat_en' => 'Brand System / Flagship',
        'image' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?q=85&w=1400&auto=format&fit=crop',
        'stack' => '1C-Bitrix Multi-site, PHP 8.2 PSR-4, Custom Components, Canvas 2D, Docker',
        'metrics_ru' => [['value' => '€18M', 'label' => 'Раунд Series B'], ['value' => '3 языка', 'label' => 'Многосайтовость'], ['value' => '98/100', 'label' => 'PageSpeed'], ['value' => '0.01', 'label' => 'CLS']],
        'metrics_en' => [['value' => '€18M', 'label' => 'Series B Raised'], ['value' => '3 Locales', 'label' => 'Multi-Site'], ['value' => '98/100', 'label' => 'PageSpeed'], ['value' => '0.01', 'label' => 'CLS']],
        'challenge_ru' => '<p>Перед раундом инвестиций Series B компании требовался единый многоязычный флагман, объединяющий пресс-центр, презентацию технологии и приём B2B-заявок.</p>',
        'challenge_en' => '<p>Ahead of their Series B raise, Cortex needed a unified multilingual flagship connecting investor storytelling, engineering specs, and B2B inquiries.</p>',
        'solution_ru' => '<p>Построили многосайтовую архитектуру с единым кодом шаблонов в /local/, автоматической расстановкой hreflang и интеграцией B2B-лидов напрямую в CRM.</p>',
        'solution_en' => '<p>Delivered a multi-site architecture sharing clean /local/ templates, automated hreflang directives, and direct CRM lead webhooks.</p>',
        'quote_ru' => 'Инвесторы отдельно отметили уровень проработки нашего цифрового флагмана.',
        'quote_en' => 'Series B partners repeatedly cited our digital flagship as setting the category standard.',
        'quote_author' => 'Marcus Weber, Co-Founder at Cortex Mobility',
    ],
    [
        'code' => 'kinetix-finance',
        'sort' => 40,
        'name_ru' => 'Приватный финтех-портал и калькулятор доходности',
        'name_en' => 'Private wealth fintech platform & live yield configurator',
        'preview_ru' => 'Корпоративный портал инвестиционного дома с серверным расчётом портфеля и жёсткими требованиями безопасности.',
        'preview_en' => 'Institutional wealth platform with server-validated yield modeling and strict enterprise security.',
        'client' => 'Kinetix Private Wealth',
        'year' => '2026',
        'category' => 'saas',
        'cat_ru' => 'Fintech & AI',
        'cat_en' => 'Fintech / Enterprise',
        'image' => 'https://images.unsplash.com/photo-1639322537228-f710d846310a?q=85&w=1400&auto=format&fit=crop',
        'stack' => '1C-Bitrix D7, CSRF / Security Hardening, Highload Leads, EventManager, SCSS',
        'metrics_ru' => [['value' => '+53%', 'label' => 'Квалифицированных заявок'], ['value' => '100%', 'label' => 'Прохождение пентеста'], ['value' => '0.7s', 'label' => 'TTFB'], ['value' => '24/7', 'label' => 'CRM-синхронизация']],
        'metrics_en' => [['value' => '+53%', 'label' => 'Qualified Leads'], ['value' => '100%', 'label' => 'Pen-Test Pass'], ['value' => '0.7s', 'label' => 'TTFB'], ['value' => '24/7', 'label' => 'CRM Sync']],
        'challenge_ru' => '<p>Финтех-компании требовалась замена устаревшего сайта на защищённую платформу с интерактивным калькулятором и сквозной передачей лидов в Битрикс24.</p>',
        'challenge_en' => '<p>The wealth firm needed to replace a legacy portal with a security-hardened platform featuring live yield calculations and Bitrix24 CRM sync.</p>',
        'solution_ru' => '<p>Разработали серверные D7-контроллеры с проверкой bitrix_sessid, хранение заявок в Highload-блоке и асинхронную отправку сделок по вебхуку.</p>',
        'solution_en' => '<p>Built server-side D7 controllers with bitrix_sessid CSRF guards, Highload lead auditing, and automated CRM webhook dispatch.</p>',
        'quote_ru' => 'Безупречная архитектура: аудит безопасности прошёл с первого раза без единого замечания.',
        'quote_en' => 'Impeccable engineering — our external security audit passed on the first review with zero findings.',
        'quote_author' => 'Elena Morozova, CTO at Kinetix',
    ],
    [
        'code' => 'solis-architecture',
        'sort' => 50,
        'name_ru' => 'Цифровой шоурум архитектурного бюро в Цюрихе',
        'name_en' => 'Minimalist digital monograph for a Zurich architecture studio',
        'preview_ru' => 'Журнальная вёрстка, плавная сетка проектов и редактируемые блоки для контент-команды без участия программистов.',
        'preview_en' => 'Editorial monograph with fluid spatial grids and self-managed editorial blocks for studio curators.',
        'client' => 'Solis Architects',
        'year' => '2025',
        'category' => 'brand',
        'cat_ru' => 'Бренд-системы',
        'cat_en' => 'Architecture / Editorial',
        'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=85&w=1400&auto=format&fit=crop',
        'stack' => '1C-Bitrix IBlocks, TaggedCache, WebP Pipeline, Schema.org, Vanilla JS',
        'metrics_ru' => [['value' => '99/100', 'label' => 'Mobile Performance'], ['value' => '15 мин', 'label' => 'Публикация кейса'], ['value' => '+88%', 'label' => 'Органический трафик'], ['value' => 'CSSDA', 'label' => 'Site of the Day']],
        'metrics_en' => [['value' => '99/100', 'label' => 'Mobile Performance'], ['value' => '15 min', 'label' => 'Case Publishing'], ['value' => '+88%', 'label' => 'Organic Traffic'], ['value' => 'CSSDA', 'label' => 'Site of the Day']],
        'challenge_ru' => '<p>Архитекторам нужен был сайт уровня печатной монографии, где партнёры могут самостоятельно выкладывать новые объекты за 15 минут.</p>',
        'challenge_en' => '<p>Partners wanted a monograph-grade website where studio editors could publish new architectural works in 15 minutes.</p>',
        'solution_ru' => '<p>Настроили структурированные инфоблоки с автоматическим сбросом тегированного кеша и оптимизацией изображений под Retina.</p>',
        'solution_en' => '<p>Configured structured IBlocks with automatic TaggedCache invalidation and crisp Retina image pipelines.</p>',
        'quote_ru' => 'Наконец-то наш сайт выглядит так же чисто, как наши здания.',
        'quote_en' => 'At last our digital presence feels as calm and intentional as our buildings.',
        'quote_author' => 'Lukas Steiner, Partner at Solis Architects',
    ],
    [
        'code' => 'vesper-ai',
        'sort' => 60,
        'name_ru' => 'Интерактивная платформа оркестрации AI-агентов',
        'name_en' => 'Interactive product flagship for autonomous AI orchestration',
        'preview_ru' => 'Тёмный SaaS-флагман с живыми визуализациями потоков данных, документацией и конверсионным тарификатором.',
        'preview_en' => 'Dark-mode SaaS flagship featuring real-time telemetry visuals, docs hub, and interactive tier calculator.',
        'client' => 'Vesper AI Labs',
        'year' => '2026',
        'category' => 'saas',
        'cat_ru' => 'Fintech & AI',
        'cat_en' => 'AI / SaaS Product',
        'image' => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?q=85&w=1400&auto=format&fit=crop',
        'stack' => '1C-Bitrix D7, REST API, Canvas Telemetry, Technical SEO / GEO, Docker',
        'metrics_ru' => [['value' => '3.4x', 'label' => 'Рост демо-запросов'], ['value' => '100/100', 'label' => 'SEO & Best Practices'], ['value' => '0.8s', 'label' => 'LCP'], ['value' => '14k', 'label' => 'Заявок в waitlist']],
        'metrics_en' => [['value' => '3.4x', 'label' => 'Demo Requests'], ['value' => '100/100', 'label' => 'SEO & Best Practices'], ['value' => '0.8s', 'label' => 'LCP'], ['value' => '14k', 'label' => 'Waitlist Signups']],
        'challenge_ru' => '<p>AI-стартапу требовался запуск продукта за 4 недели с сильным техническим SEO и готовностью к цитированию в AI-поисковиках (GEO).</p>',
        'challenge_en' => '<p>An AI infrastructure startup needed a 4-week launch with deep technical SEO and Generative Engine Optimization (GEO).</p>',
        'solution_ru' => '<p>Собрали модульный флагман с семантической разметкой, Schema.org JSON-LD и быстрым D7-бэкендом обработки заявок.</p>',
        'solution_en' => '<p>Shipped a modular flagship with semantic HTML, Schema.org JSON-LD, and a fast D7 lead-intake backend.</p>',
        'quote_ru' => 'Запустились точно в срок — waitlist закрылся на 14 000 пользователей в первую неделю.',
        'quote_en' => 'Launched right on schedule — our waitlist crossed 14,000 signups in week one.',
        'quote_author' => 'Daniel Cho, Founder at Vesper AI',
    ],
];

foreach ($casesData as $c) {
    $upsertElement($casesIbId, $c['code'], [
        'NAME' => $c['name_ru'],
        'PREVIEW_TEXT' => $c['preview_ru'],
        'DETAIL_TEXT' => $c['solution_ru'],
        'DETAIL_TEXT_TYPE' => 'html',
        'SORT' => $c['sort'],
    ], [
        'EN_NAME' => $c['name_en'],
        'EN_PREVIEW' => $c['preview_en'],
        'EN_DETAIL' => $c['solution_en'],
        'CLIENT' => $c['client'],
        'YEAR' => $c['year'],
        'CATEGORY' => $c['category'],
        'CATEGORY_LABEL_RU' => $c['cat_ru'],
        'CATEGORY_LABEL_EN' => $c['cat_en'],
        'IMAGE' => $c['image'],
        'STACK' => $c['stack'],
        'METRICS_RU' => json_encode($c['metrics_ru'], JSON_UNESCAPED_UNICODE),
        'METRICS_EN' => json_encode($c['metrics_en'], JSON_UNESCAPED_UNICODE),
        'CHALLENGE_RU' => $c['challenge_ru'],
        'CHALLENGE_EN' => $c['challenge_en'],
        'SOLUTION_RU' => $c['solution_ru'],
        'SOLUTION_EN' => $c['solution_en'],
        'QUOTE_TEXT_RU' => $c['quote_ru'],
        'QUOTE_TEXT_EN' => $c['quote_en'],
        'QUOTE_AUTHOR' => $c['quote_author'],
    ]);
}

// 4. IBlock 2: Services ('velorah_services') — 4 disciplines
$servicesIbId = $ensureIblock('velorah_services', 'Услуги / Disciplines', '#SITE_DIR#services/', '#SITE_DIR#services/#ELEMENT_CODE#/', [
    'EN_NAME' => 'Title (EN)',
    'EN_PREVIEW' => 'Preview (EN)',
    'EN_DETAIL' => 'Detail (EN)',
    'TIMELINE_RU' => 'Timeline (RU)',
    'TIMELINE_EN' => 'Timeline (EN)',
    'PRICE_FROM' => 'Starting Price USD',
    'DELIVERABLES_RU' => 'Deliverables JSON (RU)',
    'DELIVERABLES_EN' => 'Deliverables JSON (EN)',
    'RELATED_CAT' => 'Related Cases Category',
]);

$servicesData = [
    [
        'code' => 'digital-flagships',
        'name_ru' => 'Цифровые флагманы (Digital Flagships)',
        'name_en' => 'Digital Flagships',
        'preview_ru' => 'Корпоративные флагманы и продуктовые сайты под ключ на 1С-Битрикс D7 с фокусом на конверсию и 98+ Lighthouse.',
        'preview_en' => 'Turnkey brand flagships and enterprise 1C-Bitrix D7 websites engineered for conversion and 98+ Lighthouse.',
        'detail_ru' => '<p>Проектируем и разрабатываем главные цифровые площадки брендов: от информационной архитектуры и прототипов до кастомных модулей 1С-Битрикс D7 в /local/, тегированного кеширования и технического SEO.</p>',
        'detail_en' => '<p>We design and engineer flagship brand platforms from information architecture to custom 1C-Bitrix D7 modules inside /local/, TaggedCache, and full technical SEO.</p>',
        'timeline_ru' => '5–8 недель',
        'timeline_en' => '5–8 weeks',
        'price' => '12500',
        'del_ru' => ['Исследование и архитектура', 'Дизайн-система в Figma', 'Кастомная разработка на 1С-Битрикс D7', 'Тегированный кеш и CWV 95+', 'Schema.org JSON-LD и тех. SEO'],
        'del_en' => ['Discovery & Architecture', 'Figma Design System', 'Custom 1C-Bitrix D7 Engineering', 'TaggedCache & 95+ CWV', 'Schema.org JSON-LD & Technical SEO'],
        'rel' => 'brand',
    ],
    [
        'code' => 'creative-direction',
        'name_ru' => 'Арт-дирекшн и дизайн-системы',
        'name_en' => 'Creative Direction',
        'preview_ru' => 'Визуальный язык, типографика, сетки и масштабируемые компонентные библиотеки в Figma.',
        'preview_en' => 'Distinctive visual language, editorial typography, and scalable Figma component architecture.',
        'detail_ru' => '<p>Создаём визуальную систему, которая выделяет бренд среди шаблонных конкурентов: подбираем шрифтовые пары, цветовые токены, правила композиции и интерактивные состояния компонентов.</p>',
        'detail_en' => '<p>We craft visual identities that cut through generic SaaS noise: custom typographic hierarchy, color tokens, and living design systems.</p>',
        'timeline_ru' => '2–3 недели',
        'timeline_en' => '2–3 weeks',
        'price' => '4800',
        'del_ru' => ['Концепция и мудборды', 'UI-кит и дизайн-токены', 'Адаптивные макеты (Mobile-First)', 'Гайдлайн для команды'],
        'del_en' => ['Art Direction & Concept', 'UI Kit & Design Tokens', 'Responsive Layouts (Mobile-First)', 'Team Design Guidelines'],
        'rel' => 'brand',
    ],
    [
        'code' => 'interactive-3d',
        'name_ru' => 'Интерактивный 3D и моушн',
        'name_en' => 'Interactive 3D & Motion',
        'preview_ru' => 'Плавные 60fps-анимации, Canvas/WebGL-сцены и тактильные микровзаимодействия без просадки скорости.',
        'preview_en' => 'Hardware-accelerated 60fps motion, Canvas/WebGL scenes, and tactile micro-interactions without bloat.',
        'detail_ru' => '<p>Проектируем осмысленный моушн, который усиливает продукт: параллакс, spotlight-эффекты, Canvas-визуализации и ленивую загрузку тяжёлых сцен с сохранением зелёных метрик LCP и INP.</p>',
        'detail_en' => '<p>We build purposeful motion that elevates product storytelling while strictly preserving green LCP and INP Core Web Vitals.</p>',
        'timeline_ru' => '3–5 недель',
        'timeline_en' => '3–5 weeks',
        'price' => '6800',
        'del_ru' => ['Motion-прототипирование в коде', 'Canvas / WebGL-сцены', 'Оптимизация 60fps на мобильных', 'Поддержка prefers-reduced-motion'],
        'del_en' => ['In-Code Motion Prototypes', 'Canvas / WebGL Scenes', 'Mobile 60fps Optimization', 'Reduced-Motion Accessibility'],
        'rel' => 'web-3d',
    ],
    [
        'code' => 'design-engineering',
        'name_ru' => '1С-Битрикс D7 и веб-инжиниринг',
        'name_en' => 'Design Engineering & Bitrix D7',
        'preview_ru' => 'Чистая архитектура в /local/, D7 ORM, Highload-блоки, AJAX-контроллеры, многосайтовость и интеграция с Битрикс24.',
        'preview_en' => 'Clean /local/ architecture, D7 ORM, Highload Blocks, AJAX Controllers, multi-site, and Bitrix24 CRM sync.',
        'detail_ru' => '<p>Берём сложные задачи на 1С-Битрикс: пишем собственные D7-компоненты и модули, настраиваем тегированный и композитный кеш, защищённые формы с bitrix_sessid и интеграции с CRM/API.</p>',
        'detail_en' => '<p>Senior 1C-Bitrix D7 engineering: custom modules, Controllerable AJAX components, TaggedCache, CSRF-hardened forms, and CRM/API integrations.</p>',
        'timeline_ru' => '4–6 недель',
        'timeline_en' => '4–6 weeks',
        'price' => '8400',
        'del_ru' => ['Модульная архитектура /local/ (PSR-4)', 'D7 AJAX-контроллеры и Highload-блоки', 'Многосайтовость RU / EN', 'Интеграция с Битрикс24 / API', 'Docker и CI/CD деплой'],
        'del_en' => ['Modular /local/ Architecture (PSR-4)', 'D7 AJAX Controllers & Highload Blocks', 'RU / EN Multi-Site', 'Bitrix24 CRM / API Webhooks', 'Docker & CI/CD Pipelines'],
        'rel' => 'saas',
    ],
];

foreach ($servicesData as $idx => $s) {
    $upsertElement($servicesIbId, $s['code'], [
        'NAME' => $s['name_ru'],
        'PREVIEW_TEXT' => $s['preview_ru'],
        'DETAIL_TEXT' => $s['detail_ru'],
        'DETAIL_TEXT_TYPE' => 'html',
        'SORT' => ($idx + 1) * 10,
    ], [
        'EN_NAME' => $s['name_en'],
        'EN_PREVIEW' => $s['preview_en'],
        'EN_DETAIL' => $s['detail_en'],
        'TIMELINE_RU' => $s['timeline_ru'],
        'TIMELINE_EN' => $s['timeline_en'],
        'PRICE_FROM' => $s['price'],
        'DELIVERABLES_RU' => json_encode($s['del_ru'], JSON_UNESCAPED_UNICODE),
        'DELIVERABLES_EN' => json_encode($s['del_en'], JSON_UNESCAPED_UNICODE),
        'RELATED_CAT' => $s['rel'],
    ]);
}

// 5. IBlock 3: Journal ('velorah_journal') — 4 editorial articles
$journalIbId = $ensureIblock('velorah_journal', 'Журнал / Journal', '#SITE_DIR#journal/', '#SITE_DIR#journal/#ELEMENT_CODE#/', [
    'EN_NAME' => 'Title (EN)',
    'EN_PREVIEW' => 'Preview (EN)',
    'EN_DETAIL' => 'Detail (EN)',
    'TAG_RU' => 'Tag (RU)',
    'TAG_EN' => 'Tag (EN)',
    'AUTHOR' => 'Author',
    'READ_TIME_RU' => 'Read Time (RU)',
    'READ_TIME_EN' => 'Read Time (EN)',
    'PUB_DATE' => 'Publish Date',
    'IMAGE' => 'Cover Image URL',
]);

$journalData = [
    [
        'code' => 'bitrix-d7-clean-architecture',
        'name_ru' => 'Чистая архитектура 1С-Битрикс D7: /local/, PSR-4 и тегированный кеш',
        'name_en' => 'Clean 1C-Bitrix D7 Architecture: /local/, PSR-4 & TaggedCache',
        'preview_ru' => 'Как организовать проект на 1С-Битрикс без технического долга: разделение логики, D7-контроллеры и автоматический сброс кеша.',
        'preview_en' => 'How to structure an enterprise 1C-Bitrix project without legacy debt using PSR-4 services, D7 controllers, and TaggedCache.',
        'detail_ru' => '<p>Главное правило современной разработки на 1С-Битрикс — никогда не править файлы ядра в <code>/bitrix/</code>. Вся бизнес-логика, модули, компоненты и шаблоны выносятся в <code>/local/</code> с автозагрузкой PSR-4.</p><p>Для каталогов и списков кейсов критично использовать <code>Bitrix\Main\Data\TaggedCache</code> с тегом <code>iblock_id_X</code>: страница отдаётся за миллисекунды, а при любом изменении элемента в админке кеш сбрасывается автоматически.</p>',
        'detail_en' => '<p>The golden rule of modern 1C-Bitrix engineering is keeping all custom templates, modules, and PSR-4 services strictly inside <code>/local/</code> so platform updates never overwrite your work.</p><p>Pairing <code>Bitrix\Main\Data\TaggedCache</code> with <code>iblock_id_X</code> tags gives sub-100ms responses while invalidating stale cache automatically the moment an editor saves a change.</p>',
        'tag_ru' => '1С-Битрикс D7',
        'tag_en' => '1C-Bitrix D7',
        'author' => 'Valeriya Cherniavskaya',
        'read_ru' => '6 мин чтения',
        'read_en' => '6 min read',
        'date' => '2026-12-18',
        'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=85&w=1400&auto=format&fit=crop',
    ],
    [
        'code' => 'core-web-vitals-luxury-web',
        'name_ru' => 'Core Web Vitals 98+ для сайтов с видео и анимациями',
        'name_en' => 'Achieving 98+ Core Web Vitals on Video-Rich Flagships',
        'preview_ru' => 'Как совместить кинематографичный Hero, плавные переходы и зелёную зону LCP / CLS / INP в Google PageSpeed.',
        'preview_en' => 'Balancing cinematic hero video, tactile motion, and green LCP, CLS, and INP scores in Google PageSpeed.',
        'detail_ru' => '<p>Тяжёлые видеофоны и кастомные шрифты часто роняют мобильный LCP ниже 4 секунд. Решение — фиксированные пропорции контейнеров (ноль CLS), WebP/AVIF постеры с <code>fetchpriority="high"</code> и запуск тяжёлых сцен через <code>IntersectionObserver</code>.</p>',
        'detail_en' => '<p>Hero videos and web fonts often push mobile LCP past 4 seconds. Explicit aspect ratios, WebP posters, and IntersectionObserver-gated scripts keep luxury sites firmly in the green zone.</p>',
        'tag_ru' => 'Performance & SEO',
        'tag_en' => 'Performance & SEO',
        'author' => 'Valeriya Cherniavskaya',
        'read_ru' => '5 мин чтения',
        'read_en' => '5 min read',
        'date' => '2026-12-04',
        'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=85&w=1400&auto=format&fit=crop',
    ],
    [
        'code' => 'highload-blocks-vs-iblocks',
        'name_ru' => 'Highload-блоки vs Инфоблоки: когда и что выбирать в Битрикс',
        'name_en' => 'Highload Blocks vs IBlocks: Choosing the Right Storage in Bitrix',
        'preview_ru' => 'Практический разбор производительности, структуры таблиц БД и сценариев для справочников и хранения заявок.',
        'preview_en' => 'A practical engineering breakdown of table performance, ORM queries, and when to use Highload Blocks for leads and dictionaries.',
        'detail_ru' => '<p>Инфоблоки идеальны для редакционного контента с SEO-вкладками, ЧПУ и разделами. Highload-блоки хранят данные в плоской таблице MySQL без лишних JOIN — поэтому справочники технологий, логи и формы заявок работают в разы быстрее.</p>',
        'detail_en' => '<p>IBlocks excel for editorial content with SEO tabs and hierarchical sections. Highload Blocks map directly to flat MySQL tables via D7 ORM, making them ideal for dictionaries and high-volume lead storage.</p>',
        'tag_ru' => 'Backend / ORM',
        'tag_en' => 'Backend / ORM',
        'author' => 'Henrik Lindqvist',
        'read_ru' => '4 мин чтения',
        'read_en' => '4 min read',
        'date' => '2026-11-22',
        'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=85&w=1400&auto=format&fit=crop',
    ],
    [
        'code' => 'tactile-design-engineering',
        'name_ru' => 'Дизайн-инжиниринг: почему прототипы нужно проверять в коде',
        'name_en' => 'Design Engineering: Why Motion Must Be Prototyped in Code',
        'preview_ru' => 'Как прямая работа с CSS-переменными, GPU-слоями и pointer-events ускоряет запуск флагманов в 2 раза.',
        'preview_en' => 'How prototyping pointer physics and GPU layers directly in CSS/JS cuts flagship handoff friction in half.',
        'detail_ru' => '<p>Статичные макеты не передают инерцию скролла и отклик интерфейса. В Velorah мы собираем интерактивный каркас с первых дней спринта — это исключает сюрпризы на этапе интеграции в CMS.</p>',
        'detail_en' => '<p>Static mockups cannot express scroll inertia or pointer feedback. Prototyping key interactions in real code from week one eliminates handoff surprises.</p>',
        'tag_ru' => 'Design Engineering',
        'tag_en' => 'Design Engineering',
        'author' => 'Kenji Takahashi',
        'read_ru' => '4 мин чтения',
        'read_en' => '4 min read',
        'date' => '2026-11-09',
        'image' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=85&w=1400&auto=format&fit=crop',
    ],
];

foreach ($journalData as $idx => $a) {
    $upsertElement($journalIbId, $a['code'], [
        'NAME' => $a['name_ru'],
        'PREVIEW_TEXT' => $a['preview_ru'],
        'DETAIL_TEXT' => $a['detail_ru'],
        'DETAIL_TEXT_TYPE' => 'html',
        'SORT' => ($idx + 1) * 10,
    ], [
        'EN_NAME' => $a['name_en'],
        'EN_PREVIEW' => $a['preview_en'],
        'EN_DETAIL' => $a['detail_en'],
        'TAG_RU' => $a['tag_ru'],
        'TAG_EN' => $a['tag_en'],
        'AUTHOR' => $a['author'],
        'READ_TIME_RU' => $a['read_ru'],
        'READ_TIME_EN' => $a['read_en'],
        'PUB_DATE' => $a['date'],
        'IMAGE' => $a['image'],
    ]);
}

// 6. IBlock 4: Awards ('velorah_awards')
$awardsIbId = $ensureIblock('velorah_awards', 'Награды / Awards', '#SITE_DIR#studio/', '#SITE_DIR#studio/', [
    'PROJECT' => 'Project',
    'YEAR' => 'Year',
    'ORG' => 'Organization',
]);
$awardsData = [
    ['code' => 'awwwards-monolith', 'name' => 'Site of the Day & Developer Award', 'org' => 'Awwwards', 'project' => 'Monolith Horology', 'year' => '2026'],
    ['code' => 'fwa-aura', 'name' => 'FWA of the Month', 'org' => 'The FWA', 'project' => 'Aura Acoustics', 'year' => '2026'],
    ['code' => 'cssda-solis', 'name' => 'Website of the Day (UI/UX/Innovation)', 'org' => 'CSS Design Awards', 'project' => 'Solis Architects', 'year' => '2025'],
    ['code' => 'reddot-cortex', 'name' => 'Best of the Best — Digital Brand', 'org' => 'Red Dot Design Award', 'project' => 'Cortex Mobility', 'year' => '2025'],
];
foreach ($awardsData as $idx => $aw) {
    $upsertElement($awardsIbId, $aw['code'], ['NAME' => $aw['name'], 'SORT' => ($idx + 1) * 10], [
        'PROJECT' => $aw['project'],
        'YEAR' => $aw['year'],
        'ORG' => $aw['org'],
    ]);
}

// 7. Highload Block 1: VelorahTechnologies & Highload Block 2: VelorahLeads
$ensureHlBlock = static function (string $name, string $tableName, array $fields): int {
    $existing = HighloadBlockTable::getList(['filter' => ['=NAME' => $name]])->fetch();
    if ($existing) {
        $hlId = (int) $existing['ID'];
    } else {
        $res = HighloadBlockTable::add(['NAME' => $name, 'TABLE_NAME' => $tableName]);
        if (!$res->isSuccess()) {
            echo "[seed-bitrix] HL {$name} error: " . implode(', ', $res->getErrorMessages()) . "\n";
            return 0;
        }
        $hlId = (int) $res->getId();
    }

    $ufEntity = 'HLBLOCK_' . $hlId;
    $userType = new CUserTypeEntity();
    foreach ($fields as $fName => $fType) {
        $existsUf = CUserTypeEntity::GetList([], ['ENTITY_ID' => $ufEntity, 'FIELD_NAME' => $fName])->Fetch();
        if (!$existsUf) {
            $userType->Add([
                'ENTITY_ID' => $ufEntity,
                'FIELD_NAME' => $fName,
                'USER_TYPE_ID' => $fType,
                'XML_ID' => $fName,
                'SORT' => 100,
                'MULTIPLE' => 'N',
                'MANDATORY' => 'N',
                'SHOW_FILTER' => 'I',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
            ]);
        }
    }
    return $hlId;
};

$techHlId = $ensureHlBlock('VelorahTechnologies', 'b_velorah_technologies', [
    'UF_XML_ID' => 'string',
    'UF_NAME' => 'string',
    'UF_CATEGORY' => 'string',
    'UF_DESCRIPTION' => 'string',
]);

if ($techHlId > 0) {
    $hl = HighloadBlockTable::getById($techHlId)->fetch();
    $dc = HighloadBlockTable::compileEntity($hl)->getDataClass();
    if ($dc::getCount() === 0) {
        $techItems = [
            ['xml' => 'bitrix-d7', 'name' => '1C-Bitrix D7 (ORM & Controllers)', 'cat' => 'CMS / Backend', 'desc' => 'Модульная разработка в /local/, Controllerable AJAX, TaggedCache и многосайтовость.'],
            ['xml' => 'php-82', 'name' => 'PHP 8.2 (OOP, PSR-4, Composer)', 'cat' => 'Backend', 'desc' => 'Строгая типизация, сервисный слой и чистая архитектура без правок ядра.'],
            ['xml' => 'highload', 'name' => 'Highload Blocks & MySQL 8 / MariaDB', 'cat' => 'Data Layer', 'desc' => 'Плоские таблицы высокой производительности для справочников, фильтров и CRM-лидов.'],
            ['xml' => 'tech-seo', 'name' => 'Technical SEO, Schema.org & CWV', 'cat' => 'SEO / Speed', 'desc' => 'Автоматический JSON-LD, hreflang, canonical и оптимизация LCP / INP / CLS.'],
            ['xml' => 'frontend', 'name' => 'Modern CSS3, Vanilla JS (ES6+) & Motion', 'cat' => 'Frontend', 'desc' => 'Лёгкий фронтенд без лишних фреймворков с 60fps-анимациями и 98+ Lighthouse.'],
            ['xml' => 'devops', 'name' => 'Docker, Linux / SSH & CI/CD', 'cat' => 'Infrastructure', 'desc' => 'Воспроизводимые окружения разработки и безопасный деплой на VPS.'],
        ];
        foreach ($techItems as $ti) {
            $dc::add([
                'UF_XML_ID' => $ti['xml'],
                'UF_NAME' => $ti['name'],
                'UF_CATEGORY' => $ti['cat'],
                'UF_DESCRIPTION' => $ti['desc'],
            ]);
        }
    }
}

$leadsHlId = $ensureHlBlock('VelorahLeads', 'b_velorah_leads', [
    'UF_REF_CODE' => 'string',
    'UF_NAME' => 'string',
    'UF_EMAIL' => 'string',
    'UF_COMPANY' => 'string',
    'UF_PACKAGE' => 'string',
    'UF_ESTIMATED_USD' => 'integer',
    'UF_OPTIONS_JSON' => 'string',
    'UF_MESSAGE' => 'string',
    'UF_LANG' => 'string',
    'UF_CREATED_AT' => 'datetime',
]);

if ($leadsHlId > 0) {
    $hl = HighloadBlockTable::getById($leadsHlId)->fetch();
    $dc = HighloadBlockTable::compileEntity($hl)->getDataClass();
    if ($dc::getCount() === 0) {
        $dc::add([
            'UF_REF_CODE' => 'VLR-2026',
            'UF_NAME' => 'Demo Client',
            'UF_EMAIL' => 'client@monolith.ch',
            'UF_COMPANY' => 'Monolith Lab',
            'UF_PACKAGE' => 'Flagship Production',
            'UF_ESTIMATED_USD' => 15300,
            'UF_OPTIONS_JSON' => 'bitrix_d7,tech_seo',
            'UF_MESSAGE' => 'Interested in a multi-site 1C-Bitrix D7 flagship launch for Q2.',
            'UF_LANG' => 'en',
            'UF_CREATED_AT' => new DateTime(),
        ]);
    }
}

BXClearCache(true);
echo "[seed-bitrix] DONE! IBlocks (Cases={$casesIbId}, Services={$servicesIbId}, Journal={$journalIbId}, Awards={$awardsIbId}), HL-Blocks (Tech={$techHlId}, Leads={$leadsHlId}).\n";
