<?php
declare(strict_types=1);

use Velorah\Core\Services\LocaleService;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];

$GLOBALS['VELORAH_IS_HOME'] = false;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => $t['work_title'],
    'description' => $t['work_desc'],
    'badge' => $t['work_badge'],
    'hero_title' => $t['work_title'],
    'hero_desc' => $t['work_desc'],
    'schema_type' => 'WebPage',
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_work'], 'url' => $prefix . '/work/'],
    ],
];

$APPLICATION->SetTitle($t['work_title']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';
?>
<section class="vl-section">
  <div class="vl-container">
    <?php
    $APPLICATION->IncludeComponent('velorah:cases.list', '.default', [
        'LANG' => $lang,
        'SHOW_FILTERS' => 'Y',
    ]);
    ?>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
