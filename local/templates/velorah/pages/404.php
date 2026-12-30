<?php
declare(strict_types=1);

use Velorah\Core\Services\LocaleService;

include_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/urlrewrite.php';

CHTTP::SetStatus('404 Not Found');
@define('ERROR_404', 'Y');

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

global $APPLICATION;

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];

$GLOBALS['VELORAH_IS_HOME'] = true;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => '404 — ' . $t['not_found_title'],
    'description' => $t['not_found_desc'],
];

$APPLICATION->SetTitle('404');
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';
?>
<section class="vl-section" style="padding:180px 0 140px;text-align:center;">
  <div class="vl-container">
    <div style="font-size:clamp(5rem,14vw,9rem);font-weight:600;letter-spacing:-0.05em;line-height:1;color:rgba(255,255,255,0.9);margin-bottom:18px;">404</div>
    <h1 class="section-head__title" style="margin-bottom:14px;"><?= htmlspecialchars($t['not_found_title'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="section-head__desc" style="margin:0 auto 32px;max-width:520px;"><?= htmlspecialchars($t['not_found_desc'], ENT_QUOTES, 'UTF-8') ?></p>
    <a href="<?= $prefix === '' ? '/' : $prefix . '/' ?>" class="btn btn--primary">
      <span class="btn__slider">
        <span><?= htmlspecialchars($t['not_found_btn'], ENT_QUOTES, 'UTF-8') ?></span>
        <span><?= htmlspecialchars($t['not_found_btn'], ENT_QUOTES, 'UTF-8') ?></span>
      </span>
    </a>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
