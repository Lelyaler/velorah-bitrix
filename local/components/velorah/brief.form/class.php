<?php

declare(strict_types=1);

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Contract\Controllerable;
use Velorah\Core\Services\LeadService;
use Velorah\Core\Services\LocaleService;

/**
 * Custom Bitrix D7 Component: velorah:brief.form
 * Exposes CSRF-protected D7 AJAX endpoints for budget calculation and lead submission into Highload Block 'VelorahLeads'.
 */
class VelorahBriefFormComponent extends CBitrixComponent implements Controllerable
{
    public function configureActions(): array
    {
        return [
            'submit' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
                    new ActionFilter\Csrf(),
                ],
                '-prefilters' => [
                    ActionFilter\Authentication::class,
                ],
                'postfilters' => [],
            ],
            'calculate' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST, ActionFilter\HttpMethod::METHOD_GET]),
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
        $this->arResult['LANG'] = (string) ($this->arParams['LANG'] ?? LocaleService::getLang());
        $this->arResult['SESSID'] = bitrix_sessid();
        $this->includeComponentTemplate();
    }

    /**
     * @return array<string, mixed>
     */
    public function calculateAction(string $package = 'flagship', string $addons = ''): array
    {
        $addonList = array_values(array_filter(array_map('trim', explode(',', $addons))));
        $service = new LeadService();
        return ['ok' => true] + $service->calculate($package, $addonList);
    }

    /**
     * @return array<string, mixed>
     */
    public function submitAction(
        string $name = '',
        string $email = '',
        string $company = '',
        string $package = 'Flagship Production',
        int $estimated_usd = 12500,
        string $options = '',
        string $message = '',
        string $lang = 'ru'
    ): array {
        $service = new LeadService();
        return $service->createLead([
            'name' => $name,
            'email' => $email,
            'company' => $company,
            'package' => $package,
            'estimated_usd' => $estimated_usd,
            'options' => $options,
            'message' => $message,
            'lang' => $lang,
        ]);
    }
}
