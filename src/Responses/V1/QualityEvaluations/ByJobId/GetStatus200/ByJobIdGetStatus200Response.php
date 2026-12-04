<?php

declare(strict_types=1);

namespace DeepLSDK\Responses\V1\QualityEvaluations\ByJobId\GetStatus200;

final class ByJobIdGetStatus200Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\DeepLSDK\DTOs\QualityEvaluation\Done::class, \DeepLSDK\DTOs\QualityEvaluation\Failed::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'job_id',
                'segments',
                'status',
            ],
            'enum' => [
                'status' => [
                    'done',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'error',
                'job_id',
                'status',
            ],
            'enum' => [
                'status' => [
                    'error',
                ],
            ],
        ],
    ];
}
