<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Velorah\Core\Services\LocaleService;

$lang = (string) ($arResult['LANG'] ?? LocaleService::getLang());
$t = LocaleService::all($lang);
$sessid = (string) ($arResult['SESSID'] ?? bitrix_sessid());
?>
<form class="vl-form" id="velorahBriefForm" data-lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" data-sessid="<?= htmlspecialchars($sessid, ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="sessid" value="<?= htmlspecialchars($sessid, ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="options" id="briefOptionsInput" value="">

  <div class="vl-form-row">
    <div class="vl-field">
      <label for="briefName"><?= htmlspecialchars($t['contact_name'], ENT_QUOTES, 'UTF-8') ?> *</label>
      <input class="vl-input" id="briefName" name="name" type="text" required placeholder="<?= $lang === 'en' ? 'Alex Mercer' : 'Александр Волков' ?>">
    </div>
    <div class="vl-field">
      <label for="briefEmail"><?= htmlspecialchars($t['contact_email'], ENT_QUOTES, 'UTF-8') ?> *</label>
      <input class="vl-input" id="briefEmail" name="email" type="email" required placeholder="alex@company.com">
    </div>
  </div>

  <div class="vl-form-row">
    <div class="vl-field">
      <label for="briefCompany"><?= htmlspecialchars($t['contact_company'], ENT_QUOTES, 'UTF-8') ?></label>
      <input class="vl-input" id="briefCompany" name="company" type="text" placeholder="Monolith Lab">
    </div>
    <div class="vl-field">
      <label for="briefPackage"><?= htmlspecialchars($t['contact_package'], ENT_QUOTES, 'UTF-8') ?></label>
      <select class="vl-input" id="briefPackage" name="package">
        <option value="Creative Sprint">Creative Sprint ($4,800)</option>
        <option value="Flagship Production" selected>Flagship Production ($12,500)</option>
        <option value="Dedicated Retainer">Dedicated Retainer ($8,400/mo)</option>
      </select>
    </div>
  </div>

  <div class="vl-field">
    <label for="briefBudget"><?= htmlspecialchars($t['contact_budget'], ENT_QUOTES, 'UTF-8') ?></label>
    <input class="vl-input" id="briefBudget" name="estimated_usd" type="number" min="2000" step="100" value="12500">
  </div>

  <div class="vl-field">
    <label for="briefMessage"><?= htmlspecialchars($t['contact_message'], ENT_QUOTES, 'UTF-8') ?> *</label>
    <textarea class="vl-input" id="briefMessage" name="message" rows="5" required></textarea>
  </div>

  <button type="submit" class="btn btn--primary btn--full">
    <span class="btn__slider">
      <span><?= htmlspecialchars($t['contact_submit'], ENT_QUOTES, 'UTF-8') ?></span>
      <span><?= htmlspecialchars($t['contact_submit'], ENT_QUOTES, 'UTF-8') ?></span>
    </span>
  </button>

  <div class="vl-feedback" id="briefFeedback" aria-live="polite"></div>
</form>
