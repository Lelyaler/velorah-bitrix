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
$article = $repo->getArticleByCode($code, $lang);

if (!$article) {
    CHTTP::SetStatus('404 Not Found');
    require $_SERVER['DOCUMENT_ROOT'] . '/local/templates/velorah/pages/404.php';
    exit;
}

$others = array_values(array_filter(
    $repo->getJournal($lang),
    static fn (array $a): bool => $a['code'] !== $article['code']
));

$GLOBALS['VELORAH_IS_HOME'] = false;
$GLOBALS['VELORAH_PAGE_META'] = [
    'title' => $article['title'],
    'description' => $article['preview'],
    'badge' => $article['tag'] . ' · ' . $article['read_time'] . ' · ' . $article['date'],
    'hero_title' => $article['title'],
    'hero_desc' => $article['preview'],
    'schema_type' => 'Article',
    'article' => $article,
    'breadcrumbs' => [
        ['title' => $t['breadcrumbs_home'], 'url' => $prefix === '' ? '/' : $prefix . '/'],
        ['title' => $t['nav_journal'], 'url' => $prefix . '/journal/'],
        ['title' => $article['title'], 'url' => $article['url']],
    ],
];

$APPLICATION->SetTitle($article['title']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_after.php';
?>
<section class="vl-section">
  <div class="vl-container">
    <img class="vl-detail-cover" src="<?= htmlspecialchars((string) $article['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $article['title'], ENT_QUOTES, 'UTF-8') ?>">

    <div class="vl-detail-grid">
      <article class="vl-glass-card">
        <div class="vl-prose"><?= $article['detail'] ?></div>
      </article>

      <aside class="vl-glass-card" style="position:sticky;top:104px;">
        <div class="vl-metric-card__label" style="margin-bottom:6px;"><?= $lang === 'en' ? 'Author' : 'Автор' ?></div>
        <div style="font-size:1.1rem;font-weight:500;color:#fff;margin-bottom:20px;"><?= htmlspecialchars((string) $article['author'], ENT_QUOTES, 'UTF-8') ?></div>
        <a href="<?= $prefix ?>/contact/" class="btn btn--primary btn--full" style="margin-bottom:12px;">
          <span class="btn__slider"><span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span><span><?= htmlspecialchars($t['cta_start'], ENT_QUOTES, 'UTF-8') ?></span></span>
        </a>
        <a href="<?= $prefix ?>/journal/" class="btn btn--glass btn--full">← <?= htmlspecialchars($t['nav_journal'], ENT_QUOTES, 'UTF-8') ?></a>
      </aside>
    </div>

    <?php if ($others !== []): ?>
    <div style="margin-top:56px;">
      <h2 class="section-head__title" style="margin-bottom:24px;"><?= htmlspecialchars($t['journal_related'], ENT_QUOTES, 'UTF-8') ?></h2>
      <div class="vl-journal-grid">
        <?php foreach (array_slice($others, 0, 2) as $art): ?>
          <a href="<?= htmlspecialchars((string) $art['url'], ENT_QUOTES, 'UTF-8') ?>" class="vl-article-card">
            <img class="vl-article-card__img" src="<?= htmlspecialchars((string) $art['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $art['title'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
            <div class="vl-article-card__body">
              <div class="vl-article-card__meta"><span><?= htmlspecialchars((string) $art['tag'], ENT_QUOTES, 'UTF-8') ?></span><span>·</span><span><?= htmlspecialchars((string) $art['read_time'], ENT_QUOTES, 'UTF-8') ?></span></div>
              <h3 class="vl-article-card__title"><?= htmlspecialchars((string) $art['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'; ?>
