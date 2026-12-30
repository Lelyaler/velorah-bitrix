<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Velorah\Core\Services\LocaleService;

$lang = (string) ($arResult['LANG'] ?? LocaleService::getLang());
$t = LocaleService::all($lang);
$items = $arResult['ITEMS'] ?? [];
$showFilters = !empty($arResult['SHOW_FILTERS']);
$curCat = (string) ($arResult['CATEGORY'] ?? 'all');
$curYear = (string) ($arResult['YEAR'] ?? 'all');

$categories = [
    'all' => $t['filter_all'],
    'web-3d' => $lang === 'en' ? 'Web 3D & Motion' : 'Web 3D и моушн',
    'ecommerce' => 'E-Commerce',
    'brand' => $lang === 'en' ? 'Brand Systems' : 'Бренд-системы',
    'saas' => 'Fintech & AI',
];
?>
<?php if ($showFilters): ?>
<div class="vl-filter-bar" id="casesFilterBar" data-lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
  <div class="vl-filter-tabs" role="tablist">
    <?php foreach ($categories as $key => $label): ?>
      <button type="button" class="vl-chip<?= $curCat === $key ? ' is-active' : '' ?>" data-category="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>">
        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
      </button>
    <?php endforeach; ?>
  </div>
  <div class="vl-filter-right">
    <select class="vl-select" id="casesYearFilter" aria-label="Year">
      <option value="all"<?= $curYear === 'all' ? ' selected' : '' ?>><?= htmlspecialchars($t['filter_year_all'], ENT_QUOTES, 'UTF-8') ?></option>
      <option value="2026"<?= $curYear === '2026' ? ' selected' : '' ?>>2026</option>
      <option value="2025"<?= $curYear === '2025' ? ' selected' : '' ?>>2025</option>
    </select>
    <span class="vl-filter-count"><strong id="casesCount"><?= count($items) ?></strong> <?= htmlspecialchars($t['found_label'], ENT_QUOTES, 'UTF-8') ?></span>
  </div>
</div>
<?php endif; ?>

<div class="work__grid" id="casesGrid">
  <?php foreach ($items as $item): ?>
    <article class="work-card work-card--linked reveal is-visible">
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
          <span class="work-card__cta"><?= htmlspecialchars($t['work_view_case'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
      </a>
    </article>
  <?php endforeach; ?>
</div>
