<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Velorah\Core\Services\LocaleService;
use Velorah\Core\Services\SeoService;

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];
$switch = LocaleService::getSwitchUrls();
$isHome = !empty($GLOBALS['VELORAH_IS_HOME']);
$pageMeta = is_array($GLOBALS['VELORAH_PAGE_META'] ?? null) ? $GLOBALS['VELORAH_PAGE_META'] : [];
$curPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
$tplPath = defined('SITE_TEMPLATE_PATH') ? SITE_TEMPLATE_PATH : '/local/templates/velorah';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php $APPLICATION->ShowTitle(); ?> — VELORAH</title>
  <?php $APPLICATION->ShowHead(); ?>
  <?= SeoService::renderHeadTags($pageMeta) ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $tplPath ?>/css/style.css?v=2">
  <link rel="stylesheet" href="<?= $tplPath ?>/css/multipage.css?v=1">
</head>
<body class="page">
  <div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>

  <header class="header">
    <div class="header__inner">
      <a href="<?= $prefix === '' ? '/' : $prefix . '/' ?>" class="logo" aria-label="VELORAH Homepage">
        <svg class="logo__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <polygon points="12,2 22,12 12,22 2,12" fill="currentColor" fill-opacity="0.9" />
          <polygon points="12,6 18,12 12,18 6,12" fill="currentColor" fill-opacity="0.5" />
        </svg>
        <span class="logo__text">velorah<sup class="logo__sup">®</sup></span>
      </a>

      <nav class="nav" aria-label="Main Navigation">
        <ul class="nav__list">
          <li class="nav__item nav__item--has-dropdown">
            <a href="<?= $prefix ?>/services/" class="nav__link<?= str_starts_with($curPath, $prefix . '/services/') ? ' is-current' : '' ?>">
              <?= htmlspecialchars($t['nav_discipline'], ENT_QUOTES, 'UTF-8') ?>
              <svg class="nav__chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </a>
            <div class="dropdown">
              <a href="<?= $prefix ?>/services/digital-flagships/" class="dropdown__link">Digital Flagships</a>
              <a href="<?= $prefix ?>/services/creative-direction/" class="dropdown__link">Creative Direction</a>
              <a href="<?= $prefix ?>/services/interactive-3d/" class="dropdown__link">Interactive 3D &amp; Motion</a>
              <a href="<?= $prefix ?>/services/design-engineering/" class="dropdown__link">Design Engineering</a>
              <a href="<?= $prefix ?>/services/" class="dropdown__link dropdown__link--all"><?= htmlspecialchars($t['nav_all_services'], ENT_QUOTES, 'UTF-8') ?> →</a>
            </div>
          </li>
          <li class="nav__item nav__item--has-dropdown">
            <a href="<?= $prefix ?>/work/" class="nav__link<?= str_starts_with($curPath, $prefix . '/work/') ? ' is-current' : '' ?>">
              <?= htmlspecialchars($t['nav_work'], ENT_QUOTES, 'UTF-8') ?>
              <svg class="nav__chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </a>
            <div class="dropdown">
              <a href="<?= $prefix ?>/work/monolith-horology/" class="dropdown__link">Monolith Horology</a>
              <a href="<?= $prefix ?>/work/aura-acoustics/" class="dropdown__link">Aura Acoustics</a>
              <a href="<?= $prefix ?>/work/cortex-mobility/" class="dropdown__link">Cortex Mobility</a>
              <a href="<?= $prefix ?>/work/" class="dropdown__link dropdown__link--all"><?= htmlspecialchars($t['nav_all_cases'], ENT_QUOTES, 'UTF-8') ?> →</a>
            </div>
          </li>
          <li class="nav__item">
            <a href="<?= $prefix ?>/pricing/" class="nav__link<?= str_starts_with($curPath, $prefix . '/pricing/') ? ' is-current' : '' ?>"><?= htmlspecialchars($t['nav_pricing'], ENT_QUOTES, 'UTF-8') ?></a>
          </li>
          <li class="nav__item">
            <a href="<?= $prefix ?>/studio/" class="nav__link<?= str_starts_with($curPath, $prefix . '/studio/') ? ' is-current' : '' ?>"><?= htmlspecialchars($t['nav_studio'], ENT_QUOTES, 'UTF-8') ?></a>
          </li>
          <li class="nav__item">
            <a href="<?= $prefix ?>/journal/" class="nav__link<?= str_starts_with($curPath, $prefix . '/journal/') ? ' is-current' : '' ?>"><?= htmlspecialchars($t['nav_journal'], ENT_QUOTES, 'UTF-8') ?></a>
          </li>
        </ul>
      </nav>

      <div class="header__actions">
        <div class="vl-lang-pill" role="group" aria-label="Language switch">
          <a href="<?= htmlspecialchars($switch['ru_url'], ENT_QUOTES, 'UTF-8') ?>" class="vl-lang-pill__link<?= $lang === 'ru' ? ' is-active' : '' ?>">RU</a>
          <a href="<?= htmlspecialchars($switch['en_url'], ENT_QUOTES, 'UTF-8') ?>" class="vl-lang-pill__link<?= $lang === 'en' ? ' is-active' : '' ?>">EN</a>
        </div>
        <a href="<?= $prefix ?>/contact/" class="btn btn--glass btn--sm"><?= htmlspecialchars($t['nav_contact'], ENT_QUOTES, 'UTF-8') ?></a>
        <button class="menu-btn" type="button" aria-label="Toggle menu" aria-expanded="false">
          <span class="menu-btn__line"></span>
          <span class="menu-btn__line"></span>
        </button>
      </div>
    </div>

    <div class="mobile-menu" aria-hidden="true">
      <div class="mobile-menu__content">
        <div style="display:flex;gap:8px;margin-bottom:20px;">
          <a href="<?= htmlspecialchars($switch['ru_url'], ENT_QUOTES, 'UTF-8') ?>" class="vl-chip<?= $lang === 'ru' ? ' is-active' : '' ?>">RU</a>
          <a href="<?= htmlspecialchars($switch['en_url'], ENT_QUOTES, 'UTF-8') ?>" class="vl-chip<?= $lang === 'en' ? ' is-active' : '' ?>">EN</a>
        </div>
        <ul class="mobile-menu__list">
          <li><a href="<?= $prefix ?>/work/" class="mobile-menu__link"><?= htmlspecialchars($t['nav_work'], ENT_QUOTES, 'UTF-8') ?></a></li>
          <li><a href="<?= $prefix ?>/services/" class="mobile-menu__link"><?= htmlspecialchars($t['nav_discipline'], ENT_QUOTES, 'UTF-8') ?></a></li>
          <li><a href="<?= $prefix ?>/pricing/" class="mobile-menu__link"><?= htmlspecialchars($t['nav_pricing'], ENT_QUOTES, 'UTF-8') ?></a></li>
          <li><a href="<?= $prefix ?>/studio/" class="mobile-menu__link"><?= htmlspecialchars($t['nav_studio'], ENT_QUOTES, 'UTF-8') ?></a></li>
          <li><a href="<?= $prefix ?>/journal/" class="mobile-menu__link"><?= htmlspecialchars($t['nav_journal'], ENT_QUOTES, 'UTF-8') ?></a></li>
          <li><a href="<?= $prefix ?>/contact/" class="mobile-menu__link"><?= htmlspecialchars($t['nav_contact'], ENT_QUOTES, 'UTF-8') ?></a></li>
        </ul>
      </div>
    </div>
  </header>

  <main>
<?php if (!$isHome && !empty($pageMeta['hero_title'])): ?>
    <section class="vl-page-hero">
      <div class="vl-container">
        <?php if (!empty($pageMeta['breadcrumbs']) && is_array($pageMeta['breadcrumbs'])): ?>
          <nav class="vl-breadcrumbs" aria-label="Breadcrumb">
            <?php foreach ($pageMeta['breadcrumbs'] as $idx => $crumb): ?>
              <?php if ($idx > 0): ?><span class="vl-breadcrumbs__sep">/</span><?php endif; ?>
              <?php if ($idx === count($pageMeta['breadcrumbs']) - 1): ?>
                <span class="vl-breadcrumbs__current"><?= htmlspecialchars((string) $crumb['title'], ENT_QUOTES, 'UTF-8') ?></span>
              <?php else: ?>
                <a href="<?= htmlspecialchars((string) $crumb['url'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $crumb['title'], ENT_QUOTES, 'UTF-8') ?></a>
              <?php endif; ?>
            <?php endforeach; ?>
          </nav>
        <?php endif; ?>
        <?php if (!empty($pageMeta['badge'])): ?>
          <span class="badge badge--glass"><span class="badge__dot"></span><?= htmlspecialchars((string) $pageMeta['badge'], ENT_QUOTES, 'UTF-8') ?></span>
        <?php endif; ?>
        <h1 class="vl-page-hero__title"><?= htmlspecialchars((string) $pageMeta['hero_title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <?php if (!empty($pageMeta['hero_desc'])): ?>
          <p class="vl-page-hero__desc"><?= htmlspecialchars((string) $pageMeta['hero_desc'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
      </div>
    </section>
<?php endif; ?>
