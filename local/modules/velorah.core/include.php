<?php

declare(strict_types=1);

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses('velorah.core', [
    'Velorah\\Core\\Services\\LocaleService' => 'lib/Services/LocaleService.php',
    'Velorah\\Core\\Services\\IblockRepository' => 'lib/Services/IblockRepository.php',
    'Velorah\\Core\\Services\\LeadService' => 'lib/Services/LeadService.php',
    'Velorah\\Core\\Services\\SeoService' => 'lib/Services/SeoService.php',
]);
