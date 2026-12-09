<?php

namespace App\Reports;

interface ReportInterface
{
    public static function key(): string;

    public static function label(): string;

    /** @return array{columns: array<int, string>, rows: array<int, array<int, mixed>>} */
    public function run(?int $batchId = null, ?string $fromDate = null, ?string $toDate = null): array;
}
