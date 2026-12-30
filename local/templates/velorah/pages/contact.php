<?php
declare(strict_types=1);

use Velorah\Core\Services\LocaleService;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];

$GLOBALS['VELORAH_IS_HOME'] = false;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => $t['contact_form_title'],
    'description' => $t['contact_cta_desc'],
    'badge' => $t['contact_badge'],
    'hero_title' => $t['contact_cta_title'],
    'hero_desc' => $t['contact_cta_desc'],
    'schema_type' => 'WebPage',
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_contact'], 'url' => $prefix . '/contact/'],
    ],
];

$APPLICATION->SetTitle($t['contact_form_title']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';
?>
<section class="vl-section">
  <div class="vl-container">
    <div class="vl-detail-grid" style="margin-bottom:64px;">
      <div class="vl-glass-card">
        <h2 class="vl-glass-card__title"><?= htmlspecialchars($t['contact_form_title'], ENT_QUOTES, 'UTF-8') ?></h2>
        <?php
        $APPLICATION->IncludeComponent('velorah:brief.form', '.default', [
            'LANG' => $lang,
        ]);
        ?>
      </div>

      <aside class="vl-glass-card">
        <h3 class="vl-glass-card__title"><?= $lang === 'en' ? 'Direct Atelier Desk' : 'Прямые контакты' ?></h3>
        <div class="vl-prose" style="display:flex;flex-direction:column;gap:16px;">
          <div><div class="vl-metric-card__label">Email</div><strong style="color:#fff;">director@velorah.studio</strong></div>
          <div><div class="vl-metric-card__label"><?= $lang === 'en' ? 'Studios' : 'Офисы' ?></div><strong style="color:#fff;">London · Zurich · Tokyo · Minsk</strong></div>
          <div><div class="vl-metric-card__label"><?= $lang === 'en' ? 'Response SLA' : 'Время ответа' ?></div><strong style="color:#fff;"><?= $lang === 'en' ? 'Under 4 business hours' : 'В течение 4 часов' ?></strong></div>
          <div><div class="vl-metric-card__label">1C-Bitrix D7</div><span style="font-size:13px;"><?= $lang === 'en' ? 'Leads are validated via bitrix_sessid CSRF, saved to Highload Block VelorahLeads, and trigger EventManager webhook.' : 'Заявки проверяются через bitrix_sessid, сохраняются в Highload-блок VelorahLeads и запускают событие EventManager (вебхук в Битрикс24).' ?></span></div>
        </div>
      </aside>
    </div>

    <h2 class="section-head__title" style="margin-bottom:24px;"><?= htmlspecialchars($t['contact_faq_title'], ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="vl-faq">
      <details open>
        <summary><?= $lang === 'en' ? 'How do we start a project with VELORAH?' : 'Как начинается работа над проектом в VELORAH?' ?></summary>
        <p><?= $lang === 'en' ? 'Submit the brief above or transfer an estimate from our Pricing Calculator. Within 24 hours we schedule a 30-minute scoping call with a senior partner.' : 'Заполните бриф выше или перенесите расчёт из калькулятора. В течение 24 часов проводим 30-минутный созвон с партнёром и фиксируем архитектуру и сроки.' ?></p>
      </details>
      <details>
        <summary><?= $lang === 'en' ? 'Do you sign NDAs and work with enterprise 1C-Bitrix stacks?' : 'Работаете ли вы по NDA и с корпоративными проектами на 1С-Битрикс?' ?></summary>
        <p><?= $lang === 'en' ? 'Yes — all code lives strictly inside /local/ with PSR-4 architecture, D7 ORM, TaggedCache, and zero core modifications so platform updates remain seamless.' : 'Да — вся разработка ведётся строго в /local/ (PSR-4, D7 ORM, тегированный кеш, Highload-блоки) без правки ядра /bitrix/, чтобы обновления проходили безопасно.' ?></p>
      </details>
      <details>
        <summary><?= $lang === 'en' ? 'What Lighthouse performance do you guarantee?' : 'Какую скорость загрузки (Core Web Vitals) вы гарантируете?' ?></summary>
        <p><?= $lang === 'en' ? 'Every flagship production ships with 95+ Lighthouse Performance, clean semantic HTML, Schema.org JSON-LD, and edge/composite caching.' : 'Каждый флагман сдаётся с зелёной зоной Core Web Vitals (95+ Lighthouse), семантической вёрсткой, микроразметкой Schema.org JSON-LD и настроенным кешированием.' ?></p>
      </details>
    </div>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
