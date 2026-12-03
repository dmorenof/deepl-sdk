<?php

declare(strict_types=1);

namespace DeepLSDK\Responses\Errors\V3\Glossaries\ByGlossaryId\Dictionaries\OneOfPutStatus503;

final class DictionariesStatus503Response extends \Dmorenof\SdkRuntime\OneOf
{
    protected const array TYPES = [\DeepLSDK\DTOs\ErrorResponse::class, \DeepLSDK\DTOs\InfrastructureErrorResponse::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'message',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'error',
            ],
        ],
    ];
}
