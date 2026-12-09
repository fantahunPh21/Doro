<?php

namespace Tests\Feature;

use App\Models\Bin;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Item;
use App\Models\ItemGroup;
use App\Models\PoultryBatch;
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
use App\Models\PoultryShed;
use App\Models\PoultryVaccinationRecord;
use App\Models\PoultryVaccinationScheduleTemplate;
use App\Models\StockEntry;
use App\Models\Uom;
use App\Models\UomConversionFactor;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\BirnihigoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BirnihigoErpTest extends TestCase
{
    use RefreshDatabase;

    public function test_birnihigo_seeder_and_inventory_stock_entry_lifecycle(): void
    {
        $this->seed(BirnihigoSeeder::class);

        $company = Company::where('abbr', 'BIF')->firstOrFail();
        $this->assertSame('ETB', $company->default_currency);

        $wh = Warehouse::where('warehouse_name', 'Awash Feed Mill Store')->firstOrFail();
        $starter = Item::where('item_code', 'BIF-FEED-STARTER')->firstOrFail();

        $bin = Bin::where('item_id', $starter->id)->where('warehouse_id', $wh->id)->firstOrFail();
        $this->assertEquals(10000.0, $bin->actual_qty);

        // Material Issue reduces Bin, Cancel restores Bin
        $issue = StockEntry::create([
            'stock_entry_type' => 'Material Issue',
            'company_id' => $company->id,
            'posting_date' => now()->toDateString(),
        ]);
        $issue->items()->create([
            'item_id' => $starter->id,
            's_warehouse_id' => $wh->id,
            'qty' => 250,
        ]);
        $issue->submit();
        $this->assertEquals(9750.0, $bin->fresh()->actual_qty);

        $issue->cancel();
        $this->assertEquals(10000.0, $bin->fresh()->actual_qty);

        // Insufficient stock throws ValidationException
        $badIssue = StockEntry::create([
            'stock_entry_type' => 'Material Issue',
            'company_id' => $company->id,
            'posting_date' => now()->toDateString(),
        ]);
        $badIssue->items()->create([
            'item_id' => $starter->id,
            's_warehouse_id' => $wh->id,
            'qty' => 999999,
        ]);
        $this->expectException(ValidationException::class);
        $badIssue->submit();
    }

    public function test_feed_formula_bom_and_work_order_manufacturing(): void
    {
        $this->seed(BirnihigoSeeder::class);

        $wh = Warehouse::where('warehouse_name', 'Awash Feed Mill Store')->firstOrFail();
        $starter = Item::where('item_code', 'BIF-FEED-STARTER')->firstOrFail();
        $maize = Item::where('item_code', 'RAW-MAIZE')->firstOrFail();
        $soya = Item::where('item_code', 'RAW-SOYA')->firstOrFail();

        $formula = PoultryFeedFormula::create([
            'feed_name' => 'Birnihigo Starter 100kg',
            'feed_item_id' => $starter->id,
            'batch_size_kg' => 100,
            'is_active' => true,
        ]);
        $formula->ingredients()->create(['raw_material_id' => $maize->id, 'category' => 'Raw Material', 'quantity_kg' => 60]);
        $formula->ingredients()->create(['raw_material_id' => $soya->id, 'category' => 'Raw Material', 'quantity_kg' => 40]);

        $bom = $formula->createOrUpdateBom();
        $this->assertCount(2, $bom->items);

        $prod = PoultryFeedProduction::create([
            'formula_id' => $formula->id,
            'production_date' => now()->toDateString(),
            'planned_batches' => 2,
            'actual_output_kg' => 196,
        ]);
        $this->assertEquals(200.0, $prod->planned_qty_kg);
        $this->assertEquals(98.0, $prod->yield_percent);

        $wo = $prod->createWorkOrder($wh->id, $wh->id);
        $maizeBefore = Bin::where('item_id', $maize->id)->where('warehouse_id', $wh->id)->value('actual_qty');
        $starterBefore = Bin::where('item_id', $starter->id)->where('warehouse_id', $wh->id)->value('actual_qty');

        $wo->complete();

        $this->assertSame('Completed', $wo->fresh()->status);
        $this->assertEquals($maizeBefore - 120, Bin::where('item_id', $maize->id)->where('warehouse_id', $wh->id)->value('actual_qty'));
        $this->assertEquals($starterBefore + 200, Bin::where('item_id', $starter->id)->where('warehouse_id', $wh->id)->value('actual_qty'));
    }

    public function test_flock_lifecycle_daily_log_uom_vaccination_and_contract_farming(): void
    {
        $this->seed(BirnihigoSeeder::class);

        $shed = PoultryShed::where('shed_name', 'Awash Broiler House 1')->firstOrFail();
        $breed = PoultryBreed::where('breed_name', 'Cobb 500')->firstOrFail();
        $starter = Item::where('item_code', 'BIF-FEED-STARTER')->firstOrFail();
        $bagUom = Uom::where('uom_name', 'Bag')->firstOrFail();

        $tpl = PoultryVaccinationScheduleTemplate::create([
            'template_name' => 'Cobb 500 Standard',
            'breed_id' => $breed->id,
            'is_active' => true,
        ]);
        $tpl->items()->create(['age_in_days' => 7, 'vaccine_name' => 'Newcastle Lasota', 'route' => 'Drinking Water']);

        $farmer = PoultryFarmer::create(['farmer_name' => 'Awash Contract Partner 1']);
        $scheme = PoultryGrowingChargeScheme::create(['scheme_name' => 'Standard Broiler Scheme', 'is_active' => true]);
        $scheme->rates()->create(['min_weight_g' => 1500, 'max_weight_g' => 2500, 'rate_per_kg' => 12.5]);

        $batch = PoultryBatch::create([
            'shed_id' => $shed->id,
            'breed_id' => $breed->id,
            'start_date' => now()->subDays(10)->toDateString(),
            'initial_bird_count' => 1000,
            'flock_source' => 'Contract',
            'farmer_id' => $farmer->id,
            'growing_charge_scheme_id' => $scheme->id,
        ]);

        $this->assertNotNull($batch->feed_warehouse_id);
        $this->assertCount(1, $batch->vaccinationDues);

        $due = $batch->vaccinationDues()->first();
        $vacRec = PoultryVaccinationRecord::create([
            'batch_id' => $batch->id,
            'vaccination_due_id' => $due->id,
            'vaccination_date' => now()->toDateString(),
            'vaccine_name' => $due->vaccine_name,
        ]);
        $vacRec->submit();
        $this->assertSame('Completed', $due->fresh()->status);

        $log = PoultryDailyLog::create([
            'batch_id' => $batch->id,
            'log_date' => now()->toDateString(),
            'cull_count' => 5,
            'feed_item_id' => $starter->id,
            'feed_uom_id' => $bagUom->id,
            'feed_qty' => 2, // 2 bags * 50 Kg = 100 Kg
            'average_body_weight_g' => 2000,
        ]);
        $log->mortalityEntries()->create(['cause' => 'Heat Stress', 'count' => 15]);
        $log->submit();

        $batch->refresh();
        $this->assertEquals(980, $batch->current_bird_count);
        $this->assertEquals(15, $batch->total_mortality);
        $this->assertEquals(100.0, $batch->cumulative_feed_kg);
        $this->assertGreaterThan(0, $batch->fcr);

        $payout = $batch->calculateGrowingCharge();
        // 980 birds * 2.0 kg * 12.5 ETB/kg = 24,500
        $this->assertEquals(24500.0, $payout);
    }

    public function test_birnihigo_processing_cold_chain_fertilizer_hatchery_and_egg_sale(): void
    {
        $this->seed(BirnihigoSeeder::class);

        $shed = PoultryShed::where('shed_name', 'Awash Broiler House 2')->firstOrFail();
        $breed = PoultryBreed::where('breed_name', 'Ross 308')->firstOrFail();
        $wholeHalal = Item::where('item_code', 'BIF-WHOLE-HALAL')->firstOrFail();
        $fertItem = Item::where('item_code', 'BIF-FERT-ORGANIC')->firstOrFail();
        $coldWh = Warehouse::where('warehouse_name', 'Awash Broiler Cold Store')->firstOrFail();
        $fertWh = Warehouse::where('warehouse_name', 'Awash Organic Fertilizer Store')->firstOrFail();
        $customer = Customer::where('customer_name', 'Addis Ababa Hospitality Group')->firstOrFail();

        $batch = PoultryBatch::create([
            'shed_id' => $shed->id,
            'breed_id' => $breed->id,
            'start_date' => now()->subDays(35)->toDateString(),
            'initial_bird_count' => 200,
        ]);

        // Hatchery & Chick Transfer
        $hatchery = PoultryHatchery::where('hatchery_name', 'Awash Sebat Hatchery')->firstOrFail();
        $hatch = PoultryHatch::create([
            'hatchery_id' => $hatchery->id,
            'schedule_date' => now()->toDateString(),
            'eggs_set' => 1000,
            'standard_hatchability_pct' => 85,
            'actual_chicks' => 840,
        ]);
        $this->assertEquals(850, $hatch->estimated_chicks);
        $transfer = PoultryChickTransfer::create([
            'hatch_id' => $hatch->id,
            'batch_id' => $batch->id,
            'transfer_date' => now()->toDateString(),
            'quantity' => 500,
        ]);
        $transfer->submit();
        $this->assertEquals(1, $transfer->fresh()->docstatus);

        // Egg Log & Egg Sale
        $eggLog = PoultryDailyLog::create([
            'batch_id' => $batch->id,
            'log_date' => now()->toDateString(),
        ]);
        $eggLog->eggEntries()->create(['grade' => 'Table Egg', 'production_count' => 150]);
        $eggLog->submit();

        $sale = PoultryEggSale::create([
            'batch_id' => $batch->id,
            'customer_id' => $customer->id,
            'sale_date' => now()->toDateString(),
        ]);
        $sale->items()->create(['grade' => 'Table Egg', 'quantity' => 60, 'rate' => 15]);
        $sale->submit();
        $this->assertEquals(900.0, $sale->fresh()->total_amount);

        // Meat Processing & Cold Chain
        $proc = PoultryProcessingBatch::create([
            'batch_id' => $batch->id,
            'processing_date' => now()->toDateString(),
            'birds_processed' => 120,
            'live_weight_kg' => 300,
            'halal_certified' => true,
            'haccp_cleared' => true,
        ]);
        $proc->outputs()->create([
            'item_id' => $wholeHalal->id,
            'product_form' => 'Whole Bird',
            'packaging_type' => 'Vacuum-Sealed',
            'weight_kg' => 210,
            'target_warehouse_id' => $coldWh->id,
        ]);
        $proc->submit();

        $this->assertEquals(210.0, $proc->fresh()->total_output_kg);
        $this->assertEquals(70.0, $proc->fresh()->dressing_yield_pct);
        $this->assertEquals(210.0, Bin::where('item_id', $wholeHalal->id)->where('warehouse_id', $coldWh->id)->value('actual_qty'));

        $cpOk = PoultryColdChainCheckpoint::create([
            'processing_batch_id' => $proc->id,
            'stage' => 'Blast Freezing',
            'location' => 'Awash Sebat Blast Freezer',
            'temperature_c' => -19.5,
            'target_max_temp_c' => -18.0,
        ]);
        $this->assertSame('Compliant', $cpOk->haccp_status);

        $cpAlert = PoultryColdChainCheckpoint::create([
            'processing_batch_id' => $proc->id,
            'stage' => 'In Transit',
            'location' => 'Cold Truck #1',
            'temperature_c' => -12.0,
            'target_max_temp_c' => -18.0,
        ]);
        $this->assertSame('Alert', $cpAlert->haccp_status);

        $admin = User::where('email', 'admin@birnihigofarms.com')->firstOrFail();
        $this->assertGreaterThanOrEqual(2, $admin->notifications()->count());

        // Organic Fertilizer
        $fert = PoultryOrganicFertilizer::create([
            'batch_id' => $batch->id,
            'collection_date' => now()->toDateString(),
            'raw_litter_kg' => 500,
            'processed_fertilizer_kg' => 300,
            'fertilizer_item_id' => $fertItem->id,
            'target_warehouse_id' => $fertWh->id,
        ]);
        $fert->submit();
        $this->assertEquals(60.0, $fert->fresh()->conversion_yield_pct);
        $this->assertEquals(300.0, Bin::where('item_id', $fertItem->id)->where('warehouse_id', $fertWh->id)->value('actual_qty'));
    }

    public function test_admin_panel_login_and_authenticated_dashboard_and_reports(): void
    {
        $this->seed(BirnihigoSeeder::class);
        $admin = User::where('email', 'admin@birnihigofarms.com')->firstOrFail();

        $this->get('/admin/login')->assertOk();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/poultry-reports')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/roles')
            ->assertOk();
    }

    public function test_dynamic_roles_and_user_module_permissions(): void
    {
        $this->seed(BirnihigoSeeder::class);

        $role = \Spatie\Permission\Models\Role::create(['name' => 'Cold Chain Officer', 'guard_name' => 'web']);
        $role->givePermissionTo(['access:poultry_cold_chain_checkpoint', 'access:poultry_reports']);

        $user = User::create([
            'name' => 'Awash Cold Officer',
            'email' => 'cold@birnihigofarms.com',
            'password' => bcrypt('secret123'),
        ]);
        $user->assignRole($role);

        $this->actingAs($user);
        $this->assertTrue(\App\Filament\Resources\PoultryColdChainCheckpoints\PoultryColdChainCheckpointResource::canViewAny());
        $this->assertTrue(\App\Filament\Pages\PoultryReports::canAccess());
        $this->assertFalse(\App\Filament\Resources\PoultryBatches\PoultryBatchResource::canViewAny());
        $this->assertFalse(\App\Filament\Resources\Users\UserResource::canViewAny());

        // Direct permission granted to user
        $user->givePermissionTo('access:poultry_processing_batch');
        $this->assertTrue(\App\Filament\Resources\PoultryProcessingBatches\PoultryProcessingBatchResource::canViewAny());
    }

    public function test_smoke_all_filament_routes_and_all_reports(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $admin = User::where('email', 'admin@birnihigofarms.com')->firstOrFail();
        $this->actingAs($admin);

        // Dashboard, Profile, and Reports page
        $this->get('/admin')->assertOk();
        $this->get('/admin/profile')->assertOk();
        $this->get('/admin/poultry-reports')->assertOk();

        // All 33 Filament Resources (index + create)
        $slugs = [
            'poultry-batches', 'poultry-daily-logs', 'poultry-sheds', 'poultry-breeds', 'poultry-benchmarks',
            'poultry-vaccination-schedule-templates', 'poultry-vaccination-dues', 'poultry-vaccination-records',
            'poultry-feed-formulas', 'poultry-feed-productions',
            'poultry-hatcheries', 'poultry-hatches', 'poultry-chick-transfers',
            'poultry-farmers', 'poultry-growing-charge-schemes',
            'poultry-processing-batches', 'poultry-cold-chain-checkpoints', 'poultry-organic-fertilizers',
            'poultry-egg-sales', 'customers',
            'items', 'item-groups', 'warehouses', 'bins', 'stock-entries', 'boms', 'work-orders', 'uoms', 'uom-conversion-factors',
            'companies', 'poultry-settings', 'users', 'roles',
        ];
        foreach ($slugs as $slug) {
            $this->get("/admin/{$slug}")->assertOk();
            $this->get("/admin/{$slug}/create")->assertOk();
        }

        // All 14 Report classes
        $reportClasses = [
            \App\Reports\BatchAnalysisReport::class,
            \App\Reports\MortalityReport::class,
            \App\Reports\FeedConsumptionReport::class,
            \App\Reports\BodyweightReport::class,
            \App\Reports\EggProductionReport::class,
            \App\Reports\NetEggStockReport::class,
            \App\Reports\GrowingChargesReport::class,
            \App\Reports\ChickStockReport::class,
            \App\Reports\FeedProductionSummaryReport::class,
            \App\Reports\CompareFormulaReport::class,
            \App\Reports\VaccinationReport::class,
            \App\Reports\ProcessingColdChainReport::class,
            \App\Reports\OrganicFertilizerSummaryReport::class,
            \App\Reports\BinBalanceReport::class,
        ];
        foreach ($reportClasses as $reportClass) {
            $result = app($reportClass)->run();
            $this->assertNotEmpty($result['columns'], "{$reportClass} should return columns");
            $this->assertIsArray($result['rows'], "{$reportClass} should return rows array");
        }

        // Verify Excel (.xlsx) and PDF exports on PoultryReports
        $page = new \App\Filament\Pages\PoultryReports();
        $page->selectedReport = 'batch_analysis';

        $xlsxResponse = $page->downloadExcel();
        $this->assertSame(200, $xlsxResponse->getStatusCode());
        $this->assertFileExists($xlsxResponse->getFile()->getPathname());
        @unlink($xlsxResponse->getFile()->getPathname());

        $pdfResponse = $page->downloadPdf();
        $this->assertSame(200, $pdfResponse->getStatusCode());
        ob_start();
        $pdfResponse->sendContent();
        $pdfContent = ob_get_clean();
        $this->assertStringStartsWith('%PDF-', $pdfContent);
    }
}
