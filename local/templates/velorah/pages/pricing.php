<?php
declare(strict_types=1);

use Velorah\Core\Services\LeadService;
use Velorah\Core\Services\LocaleService;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];

$GLOBALS['VELORAH_IS_HOME'] = false;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => $t['nav_pricing'],
    'description' => $t['pricing_desc'],
    'badge' => $t['pricing_badge'],
    'hero_title' => $t['pricing_title_1'] . ' ' . $t['pricing_title_2'],
    'hero_desc' => $t['pricing_desc'],
    'schema_type' => 'WebPage',
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_pricing'], 'url' => $prefix . '/pricing/'],
    ],
];

$APPLICATION->SetTitle($t['nav_pricing']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';
?>
<section class="vl-section">
  <div class="vl-container">
    <div class="pricing__grid pricing__grid--3" style="margin-bottom:72px;">
      <div class="spotlight-card">
        <div class="spotlight-card__border"></div>
        <div class="spotlight-card__inner">
          <div class="spotlight-card__eyebrow">Creative Sprint</div>
          <div class="spotlight-card__divider"></div>
          <div class="spotlight-card__price-row"><span class="spotlight-card__price">$4,800</span><span class="spotlight-card__duration"><?= $lang === 'en' ? '/ 2 weeks' : '/ 2 недели' ?></span></div>
          <p class="spotlight-card__desc"><?= $lang === 'en' ? 'Visual direction, Figma component system, and interactive motion prototype.' : 'Визуальная концепция, дизайн-система Figma и интерактивный прототип.' ?></p>
          <div class="spotlight-card__cta"><a href="<?= $prefix ?>/contact/?package=Creative+Sprint&budget=4800" class="btn btn--glass btn--full"><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></a></div>
        </div>
      </div>

      <div class="spotlight-card spotlight-card--featured">
        <div class="spotlight-card__border"></div>
        <div class="spotlight-card__inner">
          <div class="spotlight-card__badge"><?= $lang === 'en' ? 'Most Requested' : 'Оптимальный' ?></div>
          <div class="spotlight-card__eyebrow">Flagship Production</div>
          <div class="spotlight-card__divider"></div>
          <div class="spotlight-card__price-row"><span class="spotlight-card__price">$12,500</span><span class="spotlight-card__duration"><?= $lang === 'en' ? '/ turnkey' : '/ под ключ' ?></span></div>
          <p class="spotlight-card__desc"><?= $lang === 'en' ? 'Full creative direction, bespoke frontend, and 1C-Bitrix D7 enterprise implementation.' : 'Полный цикл: арт-дирекшн, кастомный фронтенд и продакшн на 1С-Битрикс D7.' ?></p>
          <div class="spotlight-card__cta">
            <a href="<?= $prefix ?>/contact/?package=Flagship+Production&budget=12500" class="btn btn--primary btn--full">
              <span class="btn__slider"><span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span><span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span></span>
            </a>
          </div>
        </div>
      </div>

      <div class="spotlight-card">
        <div class="spotlight-card__border"></div>
        <div class="spotlight-card__inner">
          <div class="spotlight-card__eyebrow">Dedicated Retainer</div>
          <div class="spotlight-card__divider"></div>
          <div class="spotlight-card__price-row"><span class="spotlight-card__price">$8,400</span><span class="spotlight-card__duration"><?= $lang === 'en' ? '/ month' : '/ месяц' ?></span></div>
          <p class="spotlight-card__desc"><?= $lang === 'en' ? 'Embedded senior design & Bitrix D7 engineering partner for continuous product growth.' : 'Выделенная senior-команда для непрерывного развития продукта, SEO и новых фич.' ?></p>
          <div class="spotlight-card__cta"><a href="<?= $prefix ?>/contact/?package=Dedicated+Retainer&budget=8400" class="btn btn--glass btn--full"><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></a></div>
        </div>
      </div>
    </div>

    <div class="vl-glass-card" id="velorahCalculator" data-lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
      <span class="badge badge--glass"><span class="badge__dot"></span><?= htmlspecialchars($t['pricing_calc_eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
      <h2 class="section-head__title" style="margin-top:14px;"><?= htmlspecialchars($t['pricing_calc_title'], ENT_QUOTES, 'UTF-8') ?></h2>
      <p class="section-head__desc" style="margin-top:8px;"><?= htmlspecialchars($t['pricing_calc_desc'], ENT_QUOTES, 'UTF-8') ?></p>

      <div class="vl-calc-grid">
        <div>
          <h3 style="font-size:14px;text-transform:uppercase;letter-spacing:0.06em;color:rgba(255,255,255,0.5);margin-bottom:12px;"><?= htmlspecialchars($t['pricing_base_tier'], ENT_QUOTES, 'UTF-8') ?></h3>
          <div class="vl-calc-options" style="margin-bottom:28px;">
            <?php foreach (LeadService::BASE_PACKAGES as $key => $pkg): ?>
              <label class="vl-check-card">
                <span class="vl-check-card__left">
                  <input type="radio" name="calc_package" value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"<?= $key === 'flagship' ? ' checked' : '' ?>>
                  <span><?= htmlspecialchars($lang === 'en' ? $pkg['name_en'] : $pkg['name_ru'], ENT_QUOTES, 'UTF-8') ?></span>
                </span>
                <span class="vl-check-card__price">$<?= number_format($pkg['price']) ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <h3 style="font-size:14px;text-transform:uppercase;letter-spacing:0.06em;color:rgba(255,255,255,0.5);margin-bottom:12px;"><?= htmlspecialchars($t['pricing_addons'], ENT_QUOTES, 'UTF-8') ?></h3>
          <div class="vl-calc-options">
            <?php foreach (LeadService::ADDONS as $key => $addon): ?>
              <label class="vl-check-card">
                <span class="vl-check-card__left">
                  <input type="checkbox" name="calc_addon" value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>" data-price="<?= (int) $addon['price'] ?>" data-weeks="<?= (int) $addon['weeks'] ?>"<?= $key === 'bitrix_d7' ? ' checked' : '' ?>>
                  <span><?= htmlspecialchars($lang === 'en' ? $addon['label_en'] : $addon['label_ru'], ENT_QUOTES, 'UTF-8') ?></span>
                </span>
                <span class="vl-check-card__price">+$<?= number_format($addon['price']) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <aside class="vl-calc-summary">
          <div class="vl-metric-card__label"><?= htmlspecialchars($t['pricing_estimate'], ENT_QUOTES, 'UTF-8') ?></div>
          <div class="vl-calc-total" id="calcTotal">$15,300</div>
          <div class="vl-calc-weeks" id="calcWeeks">~8 weeks</div>
          <a href="<?= $prefix ?>/contact/" id="calcToBriefLink" class="btn btn--primary btn--full">
            <span class="btn__slider">
              <span><?= htmlspecialchars($t['pricing_to_brief'], ENT_QUOTES, 'UTF-8') ?></span>
              <span><?= htmlspecialchars($t['pricing_to_brief'], ENT_QUOTES, 'UTF-8') ?></span>
            </span>
          </a>
        </aside>
      </div>
    </div>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
