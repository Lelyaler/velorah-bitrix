<?php
declare(strict_types=1);

use Velorah\Core\Services\IblockRepository;
use Velorah\Core\Services\LocaleService;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];

$GLOBALS['VELORAH_IS_HOME'] = false;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => $t['services_title'],
    'description' => $t['services_desc'],
    'badge' => $t['services_badge'],
    'hero_title' => $t['services_title'],
    'hero_desc' => $t['services_desc'],
    'schema_type' => 'WebPage',
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_discipline'], 'url' => $prefix . '/services/'],
    ],
];

$APPLICATION->SetTitle($t['services_title']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';

$repo = new IblockRepository();
$services = $repo->getServices($lang);
?>
<section class="vl-section">
  <div class="vl-container">
    <div class="vl-services-grid">
      <?php foreach ($services as $idx => $srv): ?>
        <a href="<?= htmlspecialchars((string) $srv['url'], ENT_QUOTES, 'UTF-8') ?>" class="vl-service-card">
          <span class="vl-service-card__num">0<?= $idx + 1 ?></span>
          <h2 class="vl-service-card__title"><?= htmlspecialchars((string) $srv['title'], ENT_QUOTES, 'UTF-8') ?></h2>
          <p class="vl-service-card__desc"><?= htmlspecialchars((string) $srv['preview'], ENT_QUOTES, 'UTF-8') ?></p>
          <div class="vl-service-card__footer">
            <span><?= htmlspecialchars((string) $srv['timeline'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= $lang === 'en' ? 'From ' : 'От ' ?>$<?= number_format((int) $srv['price_from']) ?> →</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
