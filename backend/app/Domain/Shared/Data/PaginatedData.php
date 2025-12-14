<?php

declare(strict_types=1);

namespace App\Domain\Shared\Data;

use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

final class PaginatedData extends Data
{
    /**
     * @param  DataCollection<int, Data>  $data
     */
    public function __construct(
        public readonly DataCollection $data,
        public readonly int $current_page,
        public readonly int $per_page,
        public readonly int $total,
        public readonly int $last_page,
    ) {}

    public static function fromPaginator(LengthAwarePaginator $paginator, string $dataClass): self
    {
        return new self(
            data: $dataClass::collect($paginator->items()),
            current_page: $paginator->currentPage(),
            per_page: $paginator->perPage(),
            total: $paginator->total(),
            last_page: $paginator->lastPage(),
        );
    }
}
