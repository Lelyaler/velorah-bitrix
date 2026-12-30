<?php

declare(strict_types=1);

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Contract\Controllerable;
use Velorah\Core\Services\IblockRepository;
use Velorah\Core\Services\LocaleService;

/**
 * Custom Bitrix D7 Component: velorah:cases.list
 * Supports TaggedCache reads and native Bitrix D7 AJAX Controller filtering (BX.ajax.runComponentAction).
 */
class VelorahCasesListComponent extends CBitrixComponent implements Controllerable
{
    public function configureActions(): array
    {
        return [
            'filter' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET, ActionFilter\HttpMethod::METHOD_POST]),
                ],
                '-prefilters' => [
                    ActionFilter\Authentication::class,
                    ActionFilter\Csrf::class,
                ],
                'postfilters' => [],
            ],
        ];
    }

    public function executeComponent(): void
    {
        $lang = (string) ($this->arParams['LANG'] ?? LocaleService::getLang());
        $limit = (int) ($this->arParams['LIMIT'] ?? 0);
        $category = trim((string) ($_GET['category'] ?? ($this->arParams['CATEGORY'] ?? 'all')));
        $year = trim((string) ($_GET['year'] ?? 'all'));

        $repo = new IblockRepository();
        $this->arResult['LANG'] = $lang;
        $this->arResult['CATEGORY'] = $category;
        $this->arResult['YEAR'] = $year;
        $this->arResult['SHOW_FILTERS'] = ($this->arParams['SHOW_FILTERS'] ?? 'N') === 'Y';
        $this->arResult['ITEMS'] = $repo->getCases($lang, [
            'category' => $category,
            'year' => $year,
            'limit' => $limit,
        ]);

        $this->includeComponentTemplate();
    }

    /**
     * D7 AJAX action: /bitrix/services/main/ajax.php?c=velorah:cases.list&action=filter&mode=class
     *
     * @return array<string, mixed>
     */
    public function filterAction(string $category = 'all', string $year = 'all', string $lang = 'ru'): array
    {
        $safeLang = $lang === 'en' ? 'en' : 'ru';
        $repo = new IblockRepository();
        $items = $repo->getCases($safeLang, [
            'category' => trim($category) ?: 'all',
            'year' => trim($year) ?: 'all',
        ]);

        $t = LocaleService::all($safeLang);
        $htmlParts = [];
        foreach ($items as $item) {
            $img = htmlspecialchars((string) $item['image'], ENT_QUOTES, 'UTF-8');
            $url = htmlspecialchars((string) $item['url'], ENT_QUOTES, 'UTF-8');
            $title = htmlspecialchars((string) $item['title'], ENT_QUOTES, 'UTF-8');
            $client = htmlspecialchars((string) $item['client'], ENT_QUOTES, 'UTF-8');
            $yr = htmlspecialchars((string) $item['year'], ENT_QUOTES, 'UTF-8');
            $catLabel = htmlspecialchars((string) $item['category_label'], ENT_QUOTES, 'UTF-8');
            $cta = htmlspecialchars((string) $t['work_view_case'], ENT_QUOTES, 'UTF-8');

            $htmlParts[] = <<<HTML
<article class="work-card work-card--linked">
  <a href="{$url}" class="work-card__anchor">
    <div class="work-card__media">
      <div class="work-card__img" style="background-image:url('{$img}')"></div>
      <span class="work-card__tag">{$catLabel}</span>
    </div>
    <div class="work-card__body">
      <div class="work-card__meta">
        <span class="work-card__year">{$yr}</span>
        <span class="work-card__client">{$client}</span>
      </div>
      <h3 class="work-card__title">{$title}</h3>
      <span class="work-card__cta">{$cta}</span>
    </div>
  </a>
</article>
HTML;
        }

        return [
            'ok' => true,
            'count' => count($items),
            'html' => implode("\n", $htmlParts),
        ];
    }
}
