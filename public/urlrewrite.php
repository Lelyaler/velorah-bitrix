<?php
$arUrlRewrite = [
    // English Multi-site (/en/) SEF rules
    [
        'CONDITION' => '#^/en/work/([^/]+)/?(?:\\?.*)?$#',
        'RULE' => 'ELEMENT_CODE=$1',
        'ID' => '',
        'PATH' => '/en/work/detail.php',
        'SORT' => 10,
    ],
    [
        'CONDITION' => '#^/en/services/([^/]+)/?(?:\\?.*)?$#',
        'RULE' => 'ELEMENT_CODE=$1',
        'ID' => '',
        'PATH' => '/en/services/detail.php',
        'SORT' => 20,
    ],
    [
        'CONDITION' => '#^/en/journal/([^/]+)/?(?:\\?.*)?$#',
        'RULE' => 'ELEMENT_CODE=$1',
        'ID' => '',
        'PATH' => '/en/journal/detail.php',
        'SORT' => 30,
    ],
    // Russian Primary site (/) SEF rules
    [
        'CONDITION' => '#^/work/([^/]+)/?(?:\\?.*)?$#',
        'RULE' => 'ELEMENT_CODE=$1',
        'ID' => '',
        'PATH' => '/work/detail.php',
        'SORT' => 40,
    ],
    [
        'CONDITION' => '#^/services/([^/]+)/?(?:\\?.*)?$#',
        'RULE' => 'ELEMENT_CODE=$1',
        'ID' => '',
        'PATH' => '/services/detail.php',
        'SORT' => 50,
    ],
    [
        'CONDITION' => '#^/journal/([^/]+)/?(?:\\?.*)?$#',
        'RULE' => 'ELEMENT_CODE=$1',
        'ID' => '',
        'PATH' => '/journal/detail.php',
        'SORT' => 60,
    ],
];
