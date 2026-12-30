<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Velorah\Core\Services\LocaleService;

$lang = LocaleService::getLang();
$t = LocaleService::all($lang);
$prefix = $t['prefix'];
$tplPath = defined('SITE_TEMPLATE_PATH') ? SITE_TEMPLATE_PATH : '/local/templates/velorah';
?>
  </main>

  <footer class="footer">
    <div class="footer__container">
      <div class="footer__top">
        <div class="footer__brand">
          <div class="logo">
            <svg class="logo__icon" width="20" height="20" viewBox="0 0 24 24" fill="none"><polygon points="12,2 22,12 12,22 2,12" fill="white" fill-opacity="0.9"/></svg>
            <span class="logo__text">velorah<sup class="logo__sup">®</sup></span>
          </div>
          <p class="footer__tagline"><?= htmlspecialchars($t['footer_tagline'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <nav class="vl-footer-nav" aria-label="Footer Navigation">
          <a href="<?= $prefix ?>/work/" class="footer__link"><?= htmlspecialchars($t['nav_work'], ENT_QUOTES, 'UTF-8') ?></a>
          <a href="<?= $prefix ?>/services/" class="footer__link"><?= htmlspecialchars($t['nav_discipline'], ENT_QUOTES, 'UTF-8') ?></a>
          <a href="<?= $prefix ?>/pricing/" class="footer__link"><?= htmlspecialchars($t['nav_pricing'], ENT_QUOTES, 'UTF-8') ?></a>
          <a href="<?= $prefix ?>/studio/" class="footer__link"><?= htmlspecialchars($t['nav_studio'], ENT_QUOTES, 'UTF-8') ?></a>
          <a href="<?= $prefix ?>/journal/" class="footer__link"><?= htmlspecialchars($t['nav_journal'], ENT_QUOTES, 'UTF-8') ?></a>
          <a href="<?= $prefix ?>/contact/" class="footer__link"><?= htmlspecialchars($t['nav_contact'], ENT_QUOTES, 'UTF-8') ?></a>
        </nav>

        <div class="footer__clocks">
          <div class="clock" data-tz="Europe/London">
            <span class="clock__city">London</span>
            <span class="clock__time" id="clockLondon">--:--</span>
          </div>
          <div class="clock" data-tz="Europe/Zurich">
            <span class="clock__city">Zurich</span>
            <span class="clock__time" id="clockZurich">--:--</span>
          </div>
          <div class="clock" data-tz="Asia/Tokyo">
            <span class="clock__city">Tokyo</span>
            <span class="clock__time" id="clockTokyo">--:--</span>
          </div>
        </div>
      </div>

      <div class="footer__bottom">
        <div class="footer__copy"><?= htmlspecialchars($t['footer_copy'], ENT_QUOTES, 'UTF-8') ?></div>
        <div class="footer__socials">
          <a href="/bitrix/admin/" class="footer__link">Bitrix Admin</a>
          <a href="<?= $prefix ?>/studio/" class="footer__link">Awwwards</a>
          <a href="https://github.com/Lelyaler" target="_blank" rel="noopener noreferrer" class="footer__link">GitHub</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="<?= $tplPath ?>/js/main.js?v=1"></script>
  <script src="<?= $tplPath ?>/js/velorah-app.js?v=2"></script>
</body>
</html>
