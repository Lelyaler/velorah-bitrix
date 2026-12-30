<?php
declare(strict_types=1);

use Velorah\Core\Services\IblockRepository;
use Velorah\Core\Services\LocaleService;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];
$code = trim((string) ($_GET['ELEMENT_CODE'] ?? ''));

$repo = new IblockRepository();
$service = $repo->getServiceByCode($code, $lang);

if (!$service) {
    CHTTP::SetStatus('404 Not Found');
    require $_SERVER['DOCUMENT_ROOT'] . '/local/templates/velorah/pages/404.php';
    exit;
}

$relatedCases = $repo->getCases($lang, ['category' => $service['related_category'] ?: 'all', 'limit' => 3]);

$GLOBALS['VELORAH_IS_HOME'] = false;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => $service['title'],
    'description' => $service['preview'],
    'badge' => $t['services_badge'] . ' · ' . $service['timeline'],
    'hero_title' => $service['title'],
    'hero_desc' => $service['preview'],
    'schema_type' => 'Service',
    'service' => $service,
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_discipline'], 'url' => $prefix . '/services/'],
        ['title' => $service['title'], 'url' => $service['url']],
    ],
];

$APPLICATION->SetTitle($service['title']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';
?>
<section class="vl-section">
  <div class="vl-container">
    <div class="vl-detail-grid">
      <div>
        <div class="vl-glass-card">
          <div class="vl-prose"><?= $service['detail'] ?></div>
        </div>
        <div class="vl-glass-card">
          <h2 class="vl-glass-card__title"><?= htmlspecialchars($t['service_deliverables'], ENT_QUOTES, 'UTF-8') ?></h2>
          <div class="vl-tag-list">
            <?php foreach ($service['deliverables'] as $del): ?>
              <span class="vl-tag">✓ <?= htmlspecialchars((string) $del, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <aside class="vl-glass-card" style="position:sticky;top:104px;">
        <div class="vl-metric-card__label"><?= $lang === 'en' ? 'Starting Investment' : 'Стоимость от' ?></div>
        <div class="vl-calc-total">$<?= number_format((int) $service['price_from']) ?></div>
        <div class="vl-calc-weeks"><?= htmlspecialchars((string) $service['timeline'], ENT_QUOTES, 'UTF-8') ?></div>
        <a href="<?= $prefix ?>/contact/?service=<?= urlencode($service['title']) ?>&budget=<?= (int) $service['price_from'] ?>" class="btn btn--primary btn--full">
          <span class="btn__slider">
            <span><?= htmlspecialchars($t['service_request_btn'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($t['service_request_btn'], ENT_QUOTES, 'UTF-8') ?></span>
          </span>
        </a>
      </aside>
    </div>

    <?php if ($relatedCases !== []): ?>
    <div style="margin-top:64px;">
      <h2 class="section-head__title" style="margin-bottom:28px;"><?= htmlspecialchars($t['service_related_cases'], ENT_QUOTES, 'UTF-8') ?></h2>
      <div class="work__grid">
        <?php foreach ($relatedCases as $item): ?>
          <article class="work-card work-card--linked">
            <a href="<?= htmlspecialchars((string) $item['url'], ENT_QUOTES, 'UTF-8') ?>" class="work-card__anchor">
              <div class="work-card__media">
                <div class="work-card__img" style="background-image:url('<?= htmlspecialchars((string) $item['image'], ENT_QUOTES, 'UTF-8') ?>')"></div>
                <span class="work-card__tag"><?= htmlspecialchars((string) $item['category_label'], ENT_QUOTES, 'UTF-8') ?></span>
              </div>
              <div class="work-card__body">
                <div class="work-card__meta">
                  <span class="work-card__year"><?= htmlspecialchars((string) $item['year'], ENT_QUOTES, 'UTF-8') ?></span>
                  <span class="work-card__client"><?= htmlspecialchars((string) $item['client'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <h3 class="work-card__title"><?= htmlspecialchars((string) $item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
