<?php
declare(strict_types=1);

use Velorah\Core\Services\IblockRepository;
use Velorah\Core\Services\LocaleService;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];

$GLOBALS['VELORAH_IS_HOME'] = true;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => $lang === 'en' ? 'VELORAH — Independent Digital Atelier & 1C-Bitrix D7' : 'VELORAH — Независимое Digital-Ателье на 1С-Битрикс D7',
    'description' => $t['hero_desc'],
    'schema_type' => 'Home',
];

$APPLICATION->SetTitle($GLOBALS['VELORAH_PAGE_META']['title']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';

$repo = new IblockRepository();
$journalPreview = $repo->getJournal($lang, 2);
?>

<section class="hero" id="hero">
  <div class="hero__media">
    <video class="hero__video" autoplay loop muted playsinline preload="auto">
      <source src="https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20260703_053131_1ec3dd1c-d627-44fb-ab20-6e1fce41b0d5.mp4" type="video/mp4">
    </video>
    <div class="hero__overlay"></div>
  </div>

  <div class="hero__container">
    <div class="hero__content">
      <span class="badge badge--glass">
        <span class="badge__dot"></span>
        <?= htmlspecialchars($t['hero_badge'], ENT_QUOTES, 'UTF-8') ?>
      </span>
      <h1 class="hero__title">
        <?= htmlspecialchars($t['hero_title_1'], ENT_QUOTES, 'UTF-8') ?><br>
        <span class="hero__title-muted"><?= htmlspecialchars($t['hero_title_2'], ENT_QUOTES, 'UTF-8') ?></span>
      </h1>
      <p class="hero__description"><?= htmlspecialchars($t['hero_desc'], ENT_QUOTES, 'UTF-8') ?></p>
      <div class="hero__actions">
        <a href="<?= $prefix ?>/contact/" class="btn btn--primary">
          <span class="btn__slider">
            <span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span>
          </span>
        </a>
        <a href="<?= $prefix ?>/work/" class="btn btn--glass">
          <span class="btn__slider">
            <span><?= htmlspecialchars($t['work_all_btn'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($t['work_all_btn'], ENT_QUOTES, 'UTF-8') ?></span>
          </span>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="ticker">
  <div class="ticker__container">
    <p class="ticker__label"><?= htmlspecialchars($t['ticker_label'], ENT_QUOTES, 'UTF-8') ?></p>
    <div class="ticker__track" aria-hidden="true">
      <?php for ($loop = 0; $loop < 2; $loop++): ?>
      <div class="ticker__group">
        <span class="ticker__item">POLESTAR</span><span class="ticker__sep">/</span>
        <span class="ticker__item">RIMOWA</span><span class="ticker__sep">/</span>
        <span class="ticker__item">TEENAGE ENGINEERING</span><span class="ticker__sep">/</span>
        <span class="ticker__item">BANG &amp; OLUFSEN</span><span class="ticker__sep">/</span>
        <span class="ticker__item">AWWWARDS SITE OF THE YEAR</span><span class="ticker__sep">/</span>
        <span class="ticker__item">FWA OF THE MONTH</span><span class="ticker__sep">/</span>
        <span class="ticker__item">1C-BITRIX D7 ENTERPRISE</span><span class="ticker__sep">/</span>
      </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<section class="showcase" id="showcase">
  <div class="showcase__container">
    <div class="showcase__grid">
      <div class="showcase__intro reveal">
        <span class="badge badge--glass"><span class="badge__dot"></span><?= htmlspecialchars($t['showcase_badge'], ENT_QUOTES, 'UTF-8') ?></span>
        <h2 class="showcase__title"><?= htmlspecialchars($t['showcase_title'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p class="showcase__subtitle"><?= htmlspecialchars($t['showcase_sub'], ENT_QUOTES, 'UTF-8') ?></p>
        <div class="showcase__action">
          <a href="<?= $prefix ?>/pricing/" class="btn btn--primary">
            <span class="btn__slider">
              <span><?= htmlspecialchars($t['showcase_cta'], ENT_QUOTES, 'UTF-8') ?></span>
              <span><?= htmlspecialchars($t['showcase_cta'], ENT_QUOTES, 'UTF-8') ?></span>
            </span>
          </a>
        </div>
      </div>

      <div class="showcase__mock-wrapper" id="showcaseMock">
        <div class="mockup">
          <div class="mockup__grid">
            <div class="mockup__chat chat-panel">
              <div class="chat-panel__header">
                <div class="chat-panel__avatar">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M4.93 19.07l14.14-14.14"/></svg>
                </div>
                <div class="chat-panel__meta">
                  <div class="chat-panel__name"><?= htmlspecialchars($t['chat_role'], ENT_QUOTES, 'UTF-8') ?></div>
                  <div class="chat-panel__status"><?= htmlspecialchars($t['chat_status'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
              </div>
              <div class="chat-panel__messages" id="chatMessages">
                <div class="chat-msg chat-msg--assistant"><?= htmlspecialchars($t['chat_msg_1'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="chat-msg chat-msg--user"><?= htmlspecialchars($t['chat_msg_2'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="chat-msg chat-msg--assistant"><?= htmlspecialchars($t['chat_msg_3'], ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <form class="chat-panel__form" id="chatForm">
                <input class="chat-panel__input" id="chatInput" type="text" placeholder="<?= htmlspecialchars($t['chat_ph'], ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
                <button class="chat-panel__btn" type="submit" aria-label="Send">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                </button>
              </form>
            </div>

            <div class="mockup__preview case-preview">
              <div class="case-preview__bg">
                <video class="case-preview__video" autoplay loop muted playsinline preload="auto">
                  <source src="https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20260314_131748_f2ca2a28-fed7-44c8-b9a9-bd9acdd5ec31.mp4" type="video/mp4">
                </video>
              </div>
              <div class="case-preview__content">
                <div class="case-preview__nav">
                  <span class="case-preview__brand">Velorah<sup class="case-preview__sup">®</sup></span>
                  <div class="case-preview__links">
                    <span class="case-preview__link case-preview__link--active">Archive</span>
                    <span class="case-preview__link">D7 Core</span>
                    <span class="case-preview__link">Awards</span>
                  </div>
                  <span class="case-preview__pill">Flagship</span>
                </div>
                <div class="case-preview__hero">
                  <h3 class="case-preview__title"><?= $lang === 'en' ? 'Where architectural vision meets digital precision.' : 'Где архитектурное видение встречает цифровую точность.' ?></h3>
                  <p class="case-preview__desc"><?= $lang === 'en' ? 'Designing digital spaces for deep thinkers, bold creators, and timeless design.' : 'Проектируем цифровые пространства для брендов, создающих культуру.' ?></p>
                  <a href="<?= $prefix ?>/work/monolith-horology/" class="btn btn--glass btn--sm"><?= htmlspecialchars($t['work_view_case'], ENT_QUOTES, 'UTF-8') ?></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="work" id="work">
  <div class="work__container">
    <div class="vl-metrics-grid reveal">
      <div class="vl-metric-card"><div class="vl-metric-card__val">14</div><div class="vl-metric-card__label"><?= htmlspecialchars($t['metrics_band_awards'], ENT_QUOTES, 'UTF-8') ?></div></div>
      <div class="vl-metric-card"><div class="vl-metric-card__val">99/100</div><div class="vl-metric-card__label"><?= htmlspecialchars($t['metrics_band_lcp'], ENT_QUOTES, 'UTF-8') ?></div></div>
      <div class="vl-metric-card"><div class="vl-metric-card__val">96%</div><div class="vl-metric-card__label"><?= htmlspecialchars($t['metrics_band_clients'], ENT_QUOTES, 'UTF-8') ?></div></div>
      <div class="vl-metric-card"><div class="vl-metric-card__val">48+</div><div class="vl-metric-card__label"><?= htmlspecialchars($t['metrics_band_launches'], ENT_QUOTES, 'UTF-8') ?></div></div>
    </div>

    <div class="section-head reveal" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;">
      <div>
        <span class="badge badge--glass"><span class="badge__dot"></span><?= htmlspecialchars($t['work_badge'], ENT_QUOTES, 'UTF-8') ?></span>
        <h2 class="section-head__title"><?= htmlspecialchars($t['work_title'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p class="section-head__desc"><?= htmlspecialchars($t['work_desc'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <a href="<?= $prefix ?>/work/" class="btn btn--glass btn--sm"><?= htmlspecialchars($t['work_all_btn'], ENT_QUOTES, 'UTF-8') ?></a>
    </div>

    <?php
    $APPLICATION->IncludeComponent('velorah:cases.list', '.default', [
        'LANG' => $lang,
        'LIMIT' => 3,
        'SHOW_FILTERS' => 'N',
    ]);
    ?>
  </div>
</section>

<section class="pricing" id="pricing">
  <div class="pricing__container">
    <div class="pricing__header reveal">
      <div class="pricing__intro">
        <span class="badge badge--glass"><span class="badge__dot"></span><?= htmlspecialchars($t['pricing_badge'], ENT_QUOTES, 'UTF-8') ?></span>
        <h2 class="pricing__title"><?= htmlspecialchars($t['pricing_title_1'], ENT_QUOTES, 'UTF-8') ?><br><?= htmlspecialchars($t['pricing_title_2'], ENT_QUOTES, 'UTF-8') ?></h2>
      </div>
      <p class="pricing__desc"><?= htmlspecialchars($t['pricing_desc'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <div class="pricing__grid">
      <div class="spotlight-card reveal">
        <div class="spotlight-card__border"></div>
        <div class="spotlight-card__inner">
          <div class="spotlight-card__eyebrow">Creative Sprint</div>
          <div class="spotlight-card__divider"></div>
          <div class="spotlight-card__price-row">
            <span class="spotlight-card__price">$4,800</span>
            <span class="spotlight-card__duration"><?= $lang === 'en' ? '/ 2-week sprint' : '/ спринт 2 недели' ?></span>
          </div>
          <p class="spotlight-card__desc"><?= $lang === 'en' ? 'Rapid creative direction, Figma design system, and high-fidelity interactive prototypes.' : 'Арт-дирекшн, дизайн-система в Figma и интерактивные прототипы для быстрого запуска.' ?></p>
          <div class="spotlight-card__cta">
            <a href="<?= $prefix ?>/pricing/" class="btn btn--glass btn--full"><?= htmlspecialchars($t['pricing_calc_title'], ENT_QUOTES, 'UTF-8') ?></a>
          </div>
        </div>
      </div>

      <div class="spotlight-card spotlight-card--featured reveal">
        <div class="spotlight-card__border"></div>
        <div class="spotlight-card__inner">
          <div class="spotlight-card__badge"><?= $lang === 'en' ? 'Most Requested' : 'Самый популярный' ?></div>
          <div class="spotlight-card__eyebrow">Flagship Production</div>
          <div class="spotlight-card__divider"></div>
          <div class="spotlight-card__price-row">
            <span class="spotlight-card__price">$12,500</span>
            <span class="spotlight-card__duration"><?= $lang === 'en' ? '/ turnkey launch' : '/ запуск под ключ' ?></span>
          </div>
          <p class="spotlight-card__desc"><?= $lang === 'en' ? 'End-to-end art direction, custom motion, and production 1C-Bitrix D7 engineering with 98+ Lighthouse.' : 'Полный цикл: арт-дирекшн, интерактивный фронтенд, 1С-Битрикс D7, SEO и 98+ Lighthouse.' ?></p>
          <div class="spotlight-card__cta">
            <a href="<?= $prefix ?>/contact/?package=Flagship+Production&budget=12500" class="btn btn--primary btn--full">
              <span class="btn__slider">
                <span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span>
                <span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span>
              </span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($journalPreview !== []): ?>
<section class="vl-section" style="padding-top:40px;">
  <div class="vl-container">
    <div class="section-head reveal" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;margin-bottom:36px;">
      <div>
        <span class="badge badge--glass"><span class="badge__dot"></span><?= htmlspecialchars($t['journal_badge'], ENT_QUOTES, 'UTF-8') ?></span>
        <h2 class="section-head__title"><?= htmlspecialchars($t['journal_title'], ENT_QUOTES, 'UTF-8') ?></h2>
      </div>
      <a href="<?= $prefix ?>/journal/" class="btn btn--glass btn--sm"><?= htmlspecialchars($t['journal_all_btn'], ENT_QUOTES, 'UTF-8') ?></a>
    </div>
    <div class="vl-journal-grid">
      <?php foreach ($journalPreview as $art): ?>
        <a href="<?= htmlspecialchars((string) $art['url'], ENT_QUOTES, 'UTF-8') ?>" class="vl-article-card">
          <img class="vl-article-card__img" src="<?= htmlspecialchars((string) $art['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $art['title'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
          <div class="vl-article-card__body">
            <div class="vl-article-card__meta">
              <span><?= htmlspecialchars((string) $art['tag'], ENT_QUOTES, 'UTF-8') ?></span>
              <span>·</span>
              <span><?= htmlspecialchars((string) $art['read_time'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <h3 class="vl-article-card__title"><?= htmlspecialchars((string) $art['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="vl-article-card__desc"><?= htmlspecialchars((string) $art['preview'], ENT_QUOTES, 'UTF-8') ?></p>
            <span class="work-card__cta" style="margin-top:auto;"><?= htmlspecialchars($t['journal_read'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="contact" id="contact">
  <div class="contact__container reveal">
    <div class="contact__box">
      <span class="badge badge--glass"><span class="badge__dot"></span><?= htmlspecialchars($t['contact_badge'], ENT_QUOTES, 'UTF-8') ?></span>
      <h2 class="contact__title"><?= htmlspecialchars($t['contact_cta_title'], ENT_QUOTES, 'UTF-8') ?></h2>
      <p class="contact__desc"><?= htmlspecialchars($t['contact_cta_desc'], ENT_QUOTES, 'UTF-8') ?></p>
      <div class="contact__actions">
        <a href="<?= $prefix ?>/contact/" class="btn btn--primary btn--lg">
          <span class="btn__slider">
            <span><?= htmlspecialchars($t['contact_form_title'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($t['contact_form_title'], ENT_QUOTES, 'UTF-8') ?></span>
          </span>
        </a>
      </div>
    </div>
  </div>
</section>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
