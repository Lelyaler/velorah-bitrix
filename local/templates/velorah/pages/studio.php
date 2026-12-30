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
    'title' => $t['studio_title'],
    'description' => $t['studio_desc'],
    'badge' => $t['studio_badge'],
    'hero_title' => $t['studio_title'],
    'hero_desc' => $t['studio_desc'],
    'schema_type' => 'WebPage',
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_studio'], 'url' => $prefix . '/studio/'],
    ],
];

$APPLICATION->SetTitle($t['studio_title']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';

$repo = new IblockRepository();
$awards = $repo->getAwards($lang);
$techs = $repo->getTechnologies();
?>
<section class="vl-section">
  <div class="vl-container">
    <div class="vl-metrics-grid">
      <div class="vl-metric-card"><div class="vl-metric-card__val">14</div><div class="vl-metric-card__label"><?= htmlspecialchars($t['metrics_band_awards'], ENT_QUOTES, 'UTF-8') ?></div></div>
      <div class="vl-metric-card"><div class="vl-metric-card__val">99/100</div><div class="vl-metric-card__label"><?= htmlspecialchars($t['metrics_band_lcp'], ENT_QUOTES, 'UTF-8') ?></div></div>
      <div class="vl-metric-card"><div class="vl-metric-card__val">96%</div><div class="vl-metric-card__label"><?= htmlspecialchars($t['metrics_band_clients'], ENT_QUOTES, 'UTF-8') ?></div></div>
      <div class="vl-metric-card"><div class="vl-metric-card__val">3</div><div class="vl-metric-card__label"><?= $lang === 'en' ? 'Clients / Quarter Max' : 'Макс. проектов в квартал' ?></div></div>
    </div>

    <h2 class="section-head__title" style="margin-bottom:28px;"><?= htmlspecialchars($t['studio_team_title'], ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="vl-team-grid" style="margin-bottom:64px;">
      <div class="vl-glass-card">
        <span class="vl-tag" style="margin-bottom:14px;display:inline-block;">Creative Director · Zurich</span>
        <h3 class="vl-glass-card__title"><?= $lang === 'en' ? 'Henrik Lindqvist' : 'Хенрик Линдквист' ?></h3>
        <p class="vl-prose"><?= $lang === 'en' ? '12 years shaping flagship digital identities for luxury horology, industrial design, and mobility brands.' : '12 лет в арт-дирекшне цифровых флагманов для часовых домов, промышленного дизайна и автобрендов.' ?></p>
      </div>
      <div class="vl-glass-card">
        <span class="vl-tag" style="margin-bottom:14px;display:inline-block;">Principal Bitrix &amp; PHP Architect · Minsk</span>
        <h3 class="vl-glass-card__title"><?= $lang === 'en' ? 'Valeriya Cherniavskaya' : 'Валерия Чернявская' ?></h3>
        <p class="vl-prose"><?= $lang === 'en' ? 'Architects clean 1C-Bitrix D7 systems, Highload-block integrations, Core Web Vitals, and technical SEO.' : 'Проектирует чистые системы на 1С-Битрикс D7, Highload-блоки, оптимизацию Core Web Vitals и тех. SEO.' ?></p>
      </div>
      <div class="vl-glass-card">
        <span class="vl-tag" style="margin-bottom:14px;display:inline-block;">Creative Technologist · London</span>
        <h3 class="vl-glass-card__title"><?= $lang === 'en' ? 'Kenji Takahashi' : 'Кэндзи Такахаси' ?></h3>
        <p class="vl-prose"><?= $lang === 'en' ? 'Leads interactive WebGL shaders, tactile physics, and 60fps mobile motion engineering.' : 'Отвечает за интерактивные WebGL-шейдеры, физику микровзаимодействий и 60fps-анимации.' ?></p>
      </div>
    </div>

    <?php if ($awards !== []): ?>
    <h2 class="section-head__title" style="margin-bottom:24px;"><?= htmlspecialchars($t['studio_awards_title'], ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="vl-table-wrap" style="margin-bottom:64px;">
      <table class="vl-table">
        <thead>
          <tr>
            <th><?= $lang === 'en' ? 'Award' : 'Награда' ?></th>
            <th><?= $lang === 'en' ? 'Organization' : 'Премия' ?></th>
            <th><?= $lang === 'en' ? 'Project' : 'Проект' ?></th>
            <th><?= $lang === 'en' ? 'Year' : 'Год' ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($awards as $aw): ?>
            <tr>
              <td style="color:#fff;font-weight:500;"><?= htmlspecialchars($aw['title'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($aw['org'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($aw['project'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($aw['year'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <?php if ($techs !== []): ?>
    <h2 class="section-head__title" style="margin-bottom:24px;"><?= htmlspecialchars($t['studio_stack_title'], ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="vl-services-grid">
      <?php foreach ($techs as $tech): ?>
        <div class="vl-glass-card" style="margin-bottom:0;">
          <span class="vl-tag" style="margin-bottom:10px;display:inline-block;"><?= htmlspecialchars($tech['category'], ENT_QUOTES, 'UTF-8') ?></span>
          <h3 class="vl-glass-card__title"><?= htmlspecialchars($tech['name'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p class="vl-prose"><?= htmlspecialchars($tech['description'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
