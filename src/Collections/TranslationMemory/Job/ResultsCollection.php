<?php

declare(strict_types=1);

namespace DeepLSDK\Collections\TranslationMemory\Job;

/** @extends \SDKGenerator\Runtime\TypedArray<\DeepLSDK\DTOs\TranslationMemory\JobResult> */
final class ResultsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\TranslationMemory\JobResult::class;
}
