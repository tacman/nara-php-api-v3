<?php

return [
    'openapi-file' => __DIR__ . '/resources/nara-openapi.json',
    'namespace' => 'JoliCode\Nara\Api',
    'directory' => __DIR__ . '/generated/',
    'reference' => true,
    'strict' => false,
    'clean-generated' => true,
    'use-fixer' => true,
    'fixer-config-file' => __DIR__ . '/.php-cs-fixer.php',
];