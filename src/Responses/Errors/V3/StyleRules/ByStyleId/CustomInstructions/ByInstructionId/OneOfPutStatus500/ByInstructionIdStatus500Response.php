<?php

declare(strict_types=1);

namespace DeepLSDK\Responses\Errors\V3\StyleRules\ByStyleId\CustomInstructions\ByInstructionId\OneOfPutStatus500;

final class ByInstructionIdStatus500Response extends \SDKGenerator\Runtime\OneOf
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
