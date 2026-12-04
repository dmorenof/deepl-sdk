<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\QualityEvaluation\Segment;

/** @extends \SDKGenerator\Runtime\TypedArray<\DeepLSDK\DTOs\QualityEvaluation\Issue> */
final class ErrorsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\QualityEvaluation\Issue::class;
}
