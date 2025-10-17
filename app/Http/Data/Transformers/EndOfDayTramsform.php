<?php

namespace App\Http\Data\Transformers;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Support\DataProperty;
use Spatie\LaravelData\Support\Transformation\TransformationContext;
use Spatie\LaravelData\Transformers\Transformer;

class EndOfDayTramsform implements Transformer
{
    public function transform(DataProperty $property, mixed $value, TransformationContext $context): string
    {
        return CarbonImmutable::parse($value)
            ->endOfDay();
    }
}

