<?php

namespace App\Models;

use App\Services\NamingSeries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PoultryEggSale extends Model
{
    protected $guarded = [];

    protected $casts = [
        'sale_date' => 'date',
        'total_amount' => 'float',
        'docstatus' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (PoultryEggSale $sale): void {
            if (! $sale->name) {
                $sale->name = NamingSeries::next('poultry_egg_sales', 'ES');
            }
        });
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PoultryEggSaleItem::class, 'egg_sale_id');
    }

    public function computeAndValidateStock(): self
    {
        $items = $this->items()->get();
        $total = 0.0;
        $gradeTotals = [];

        foreach ($items as $row) {
            $amount = ((float) $row->quantity) * ((float) $row->rate);
            $row->update(['amount' => $amount]);
            $total += $amount;
            $gradeTotals[$row->grade] = ($gradeTotals[$row->grade] ?? 0) + (int) $row->quantity;
        }

        foreach ($gradeTotals as $grade => $qty) {
            $available = $this->getAvailableStock($grade);
            if ($qty > $available) {
                throw ValidationException::withMessages([
                    'items' => "Cannot sell {$qty} {$grade} eggs for batch: only {$available} available in stock.",
                ]);
            }
        }

        $this->total_amount = $total;
        $this->saveQuietly();

        return $this->fresh('items');
    }

    public function getAvailableStock(string $grade): int
    {
        $saleDate = Carbon::parse($this->sale_date)->toDateString();

        $produced = (int) (DB::table('poultry_daily_log_egg_entries as e')
            ->join('poultry_daily_logs as d', 'd.id', '=', 'e.daily_log_id')
            ->where('d.batch_id', $this->batch_id)
            ->where('d.docstatus', 1)
            ->whereDate('d.log_date', '<=', $saleDate)
            ->where('e.grade', $grade)
            ->sum('e.production_count') ?? 0);

        $soldElsewhere = (int) (DB::table('poultry_egg_sale_items as i')
            ->join('poultry_egg_sales as s', 's.id', '=', 'i.egg_sale_id')
            ->where('s.batch_id', $this->batch_id)
            ->where('s.docstatus', 1)
            ->where('s.id', '!=', $this->id ?? 0)
            ->whereDate('s.sale_date', '<=', $saleDate)
            ->where('i.grade', $grade)
            ->sum('i.quantity') ?? 0);

        return $produced - $soldElsewhere;
    }

    public function submit(): self
    {
        $this->computeAndValidateStock();
        $this->docstatus = 1;
        $this->saveQuietly();

        return $this->fresh('items');
    }

    public function cancel(): self
    {
        $this->docstatus = 2;
        $this->saveQuietly();

        return $this->fresh('items');
    }
}
