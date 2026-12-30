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
    'title' => $t['journal_title'],
    'description' => $t['journal_desc'],
    'badge' => $t['journal_badge'],
    'hero_title' => $t['journal_title'],
    'hero_desc' => $t['journal_desc'],
    'schema_type' => 'WebPage',
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_journal'], 'url' => $prefix . '/journal/'],
    ],
];

$APPLICATION->SetTitle($t['journal_title']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';

$repo = new IblockRepository();
$articles = $repo->getJournal($lang);
?>
<section class="vl-section">
  <div class="vl-container">
    <div class="vl-journal-grid">
      <?php foreach ($articles as $art): ?>
        <a href="<?= htmlspecialchars((string) $art['url'], ENT_QUOTES, 'UTF-8') ?>" class="vl-article-card">
          <img class="vl-article-card__img" src="<?= htmlspecialchars((string) $art['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $art['title'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
          <div class="vl-article-card__body">
            <div class="vl-article-card__meta">
              <span><?= htmlspecialchars((string) $art['tag'], ENT_QUOTES, 'UTF-8') ?></span>
              <span>·</span>
              <span><?= htmlspecialchars((string) $art['date'], ENT_QUOTES, 'UTF-8') ?></span>
              <span>·</span>
              <span><?= htmlspecialchars((string) $art['read_time'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <h2 class="vl-article-card__title"><?= htmlspecialchars((string) $art['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="vl-article-card__desc"><?= htmlspecialchars((string) $art['preview'], ENT_QUOTES, 'UTF-8') ?></p>
            <span class="work-card__cta" style="margin-top:auto;"><?= htmlspecialchars($t['journal_read'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
