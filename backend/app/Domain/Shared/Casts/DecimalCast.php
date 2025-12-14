<?php

declare(strict_types=1);

namespace App\Domain\Shared\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

final class DecimalCast implements CastsAttributes
{
    public function __construct(
        protected int $precision = 8,
    ) {}

    /**
     * @param  Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): string
    {
        if ($value === null) {
            return '0.00000000';
        }

        return number_format((float) $value, $this->precision, '.', '');
    }

    /**
     * @param  Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): string
    {
        if ($value === null) {
            return '0.00000000';
        }

        return number_format((float) $value, $this->precision, '.', '');
    }
}
