<?php

declare(strict_types=1);

namespace DeepLSDK\GetParams\V3;

final class StyleProfiles extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'page' => 'page',
            'page_size' => 'page_size',
        ],
        'header' => [],
    ];

    public ?int $page;
    public ?int $page_size;
}
