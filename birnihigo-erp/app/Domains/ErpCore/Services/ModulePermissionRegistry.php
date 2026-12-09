<?php

namespace App\Domains\ErpCore\Services;

use App\Models\PoultryBatch;
use App\Models\PoultryBenchmark;
use App\Models\PoultryBreed;
use App\Models\PoultryChickTransfer;
use App\Models\PoultryColdChainCheckpoint;
use App\Models\PoultryDailyLog;
use App\Models\PoultryEggSale;
use App\Models\PoultryFarmer;
use App\Models\PoultryFeedFormula;
use App\Models\PoultryFeedProduction;
use App\Models\PoultryGrowingChargeScheme;
use App\Models\PoultryHatch;
use App\Models\PoultryHatchery;
use App\Models\PoultryOrganicFertilizer;
use App\Models\PoultryProcessingBatch;
use App\Models\PoultrySettings;
use App\Models\PoultryShed;
use App\Models\PoultryVaccinationDue;
use App\Models\PoultryVaccinationRecord;
use App\Models\PoultryVaccinationScheduleTemplate;
use App\Models\Bin;
use App\Models\Bom;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Item;
use App\Models\ItemGroup;
use App\Models\StockEntry;
use App\Models\Uom;
use App\Models\UomConversionFactor;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WorkOrder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ModulePermissionRegistry
{
    /** @return array<string, string> */
    public static function modules(): array
    {
        return [
            'access:poultry_batch' => 'Flock Management — Batches',
            'access:poultry_daily_log' => 'Flock Management — Daily Logs',
            'access:poultry_shed' => 'Flock Management — Sheds',
            'access:poultry_breed' => 'Flock Management — Breeds',
            'access:poultry_benchmark' => 'Flock Management — Benchmarks',
            'access:poultry_vaccination_schedule_template' => 'Vaccination — Schedule Templates',
            'access:poultry_vaccination_due' => 'Vaccination — Due List',
            'access:poultry_vaccination_record' => 'Vaccination — Records',
            'access:poultry_feed_formula' => 'Feed Mill — Formulas',
            'access:poultry_feed_production' => 'Feed Mill — Production',
            'access:poultry_hatchery' => 'Hatchery — Hatcheries',
            'access:poultry_hatch' => 'Hatchery — Hatches',
            'access:poultry_chick_transfer' => 'Hatchery — Chick Transfers',
            'access:poultry_farmer' => 'Contract Farming — Farmers',
            'access:poultry_growing_charge_scheme' => 'Contract Farming — Growing Charge Schemes',
            'access:poultry_processing_batch' => 'Processing — Processing Batches',
            'access:poultry_cold_chain_checkpoint' => 'Processing — Cold Chain Checkpoints',
            'access:poultry_organic_fertilizer' => 'Processing — Organic Fertilizer',
            'access:poultry_egg_sale' => 'Sales — Egg Sales',
            'access:customer' => 'Sales — Customers',
            'access:item' => 'Inventory — Items',
            'access:item_group' => 'Inventory — Item Groups',
            'access:warehouse' => 'Inventory — Warehouses',
            'access:bin' => 'Inventory — Bins',
            'access:stock_entry' => 'Inventory — Stock Entries',
            'access:bom' => 'Manufacturing — BOMs',
            'access:work_order' => 'Manufacturing — Work Orders',
            'access:uom' => 'Inventory — UOMs',
            'access:uom_conversion_factor' => 'Inventory — UOM Conversion Factors',
            'access:poultry_reports' => 'Reports — Poultry & ERP Reports Page',
            'access:company' => 'Setup — Companies',
            'access:poultry_settings' => 'Setup — Poultry Settings',
            'access:user' => 'Setup — Users',
            'access:role' => 'Setup — Roles & Permissions',
        ];
    }

    public static function permissionForModel(string $modelClass): string
    {
        return 'access:' . Str::snake(class_basename($modelClass));
    }

    public static function syncPermissions(): void
    {
        foreach (array_keys(self::modules()) as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }
    }
}
