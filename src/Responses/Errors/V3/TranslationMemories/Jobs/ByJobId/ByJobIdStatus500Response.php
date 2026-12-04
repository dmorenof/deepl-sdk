<?php

declare(strict_types=1);

namespace DeepLSDK\Responses\Errors\V3\TranslationMemories\Jobs\ByJobId;

final class ByJobIdStatus500Response extends \SDKGenerator\Runtime\OneOf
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
