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
$case = $repo->getCaseByCode($code, $lang);

if (!$case) {
    CHTTP::SetStatus('404 Not Found');
    require $_SERVER['DOCUMENT_ROOT'] . '/local/templates/velorah/pages/404.php';
    exit;
}

$allCases = $repo->getCases($lang);
$nextCase = $allCases[0] ?? null;
foreach ($allCases as $idx => $c) {
    if ($c['code'] === $case['code']) {
        $nextCase = $allCases[($idx + 1) % count($allCases)];
        break;
    }
}

$GLOBALS['VELORAH_IS_HOME'] = false;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => $case['client'] . ' — ' . $case['title'],
    'description' => $case['preview'],
    'badge' => $case['category_label'] . ' · ' . $case['year'],
    'hero_title' => $case['client'] . ': ' . $case['title'],
    'hero_desc' => $case['preview'],
    'schema_type' => 'CreativeWork',
    'case' => $case,
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_work'], 'url' => $prefix . '/work/'],
        ['title' => $case['client'], 'url' => $case['url']],
    ],
];

$APPLICATION->SetTitle($case['client']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';
?>
<section class="vl-section">
  <div class="vl-container">
    <img class="vl-detail-cover" src="<?= htmlspecialchars((string) $case['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $case['client'], ENT_QUOTES, 'UTF-8') ?>">

    <?php if (!empty($case['metrics'])): ?>
    <div class="vl-metrics-grid">
      <?php foreach ($case['metrics'] as $m): ?>
        <div class="vl-metric-card">
          <div class="vl-metric-card__val"><?= htmlspecialchars((string) ($m['value'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
          <div class="vl-metric-card__label"><?= htmlspecialchars((string) ($m['label'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="vl-detail-grid">
      <div>
        <div class="vl-glass-card">
          <h2 class="vl-glass-card__title"><?= htmlspecialchars($t['case_challenge'], ENT_QUOTES, 'UTF-8') ?></h2>
          <div class="vl-prose"><?= $case['challenge'] ?></div>
        </div>

        <div class="vl-glass-card">
          <h2 class="vl-glass-card__title"><?= htmlspecialchars($t['case_solution'], ENT_QUOTES, 'UTF-8') ?></h2>
          <div class="vl-prose"><?= $case['solution'] ?></div>
        </div>

        <?php if ($case['quote_text'] !== ''): ?>
        <blockquote class="vl-quote">
          <p class="vl-quote__text">“<?= htmlspecialchars((string) $case['quote_text'], ENT_QUOTES, 'UTF-8') ?>”</p>
          <footer class="vl-quote__author">— <?= htmlspecialchars((string) $case['quote_author'], ENT_QUOTES, 'UTF-8') ?></footer>
        </blockquote>
        <?php endif; ?>
      </div>

      <aside class="vl-glass-card" style="position:sticky;top:104px;">
        <h3 class="vl-glass-card__title"><?= htmlspecialchars($t['case_stack'], ENT_QUOTES, 'UTF-8') ?></h3>
        <div class="vl-tag-list" style="margin-bottom:24px;">
          <?php foreach ($case['stack'] as $tech): ?>
            <span class="vl-tag"><?= htmlspecialchars((string) $tech, ENT_QUOTES, 'UTF-8') ?></span>
          <?php endforeach; ?>
        </div>
        <a href="<?= $prefix ?>/contact/?package=Flagship+Production&service=<?= urlencode($case['client']) ?>" class="btn btn--primary btn--full" style="margin-bottom:12px;">
          <span class="btn__slider">
            <span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span>
          </span>
        </a>
        <a href="<?= $prefix ?>/work/" class="btn btn--glass btn--full"><?= htmlspecialchars($t['case_back'], ENT_QUOTES, 'UTF-8') ?></a>
      </aside>
    </div>

    <?php if ($nextCase && $nextCase['code'] !== $case['code']): ?>
    <div style="margin-top:48px;display:flex;justify-content:flex-end;">
      <a href="<?= htmlspecialchars((string) $nextCase['url'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn--glass">
        <?= htmlspecialchars($t['case_next'], ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars((string) $nextCase['client'], ENT_QUOTES, 'UTF-8') ?>
      </a>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
