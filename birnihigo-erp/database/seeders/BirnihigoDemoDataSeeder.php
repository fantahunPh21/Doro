<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Item;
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
use App\Models\PoultryShed;
use App\Models\PoultryVaccinationRecord;
use App\Models\PoultryVaccinationScheduleTemplate;
use App\Models\Uom;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class BirnihigoDemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (PoultryBatch::count() > 0) {
            return;
        }

        $cobb = PoultryBreed::where('breed_name', 'Cobb 500')->firstOrFail();
        $ross = PoultryBreed::where('breed_name', 'Ross 308')->firstOrFail();

        foreach ([
            [$cobb->id, 7, 0.25, 22, 185],
            [$cobb->id, 14, 0.45, 55, 480],
            [$cobb->id, 21, 0.70, 95, 960],
            [$cobb->id, 28, 0.90, 135, 1550],
            [$cobb->id, 35, 1.10, 165, 2250],
            [$ross->id, 14, 0.40, 52, 465],
            [$ross->id, 28, 0.85, 132, 1520],
        ] as [$breedId, $age, $mortPct, $feedG, $bwG]) {
            PoultryBenchmark::firstOrCreate(
                ['breed_id' => $breedId, 'age_in_days' => $age],
                ['standard_mortality_pct' => $mortPct, 'standard_feed_per_bird_g' => $feedG, 'standard_body_weight_g' => $bwG]
            );
        }

        $tpl = PoultryVaccinationScheduleTemplate::firstOrCreate(
            ['template_name' => 'Cobb 500 Awash Protocol'],
            ['breed_id' => $cobb->id, 'is_active' => true]
        );
        if ($tpl->items()->count() === 0) {
            $tpl->items()->create(['age_in_days' => 1, 'vaccine_name' => 'Mareks HVT', 'route' => 'Subcutaneous', 'dosage' => '0.2 ml']);
            $tpl->items()->create(['age_in_days' => 7, 'vaccine_name' => 'Newcastle Lasota', 'route' => 'Drinking Water', 'dosage' => '1000 doses/vial']);
            $tpl->items()->create(['age_in_days' => 14, 'vaccine_name' => 'Gumboro IBD', 'route' => 'Drinking Water', 'dosage' => '1000 doses/vial']);
            $tpl->items()->create(['age_in_days' => 28, 'vaccine_name' => 'Newcastle Lasota Booster', 'route' => 'Spray', 'dosage' => '1000 doses/vial']);
        }

        $farmer = PoultryFarmer::firstOrCreate(
            ['farmer_name' => 'Awash Valley Outgrower Coop'],
            ['phone' => '+251 222 413 209', 'address' => 'Awash Sebat, Afar Region', 'is_active' => true]
        );
        PoultryFarmer::firstOrCreate(
            ['farmer_name' => 'Fentale Poultry Partners'],
            ['phone' => '+251 990 555 404', 'address' => 'Metehara Corridor, Oromia', 'is_active' => true]
        );

        $scheme = PoultryGrowingChargeScheme::firstOrCreate(
            ['scheme_name' => 'Birnihigo Standard Broiler Scheme'],
            ['is_active' => true]
        );
        if ($scheme->rates()->count() === 0) {
            $scheme->rates()->create(['min_weight_g' => 1200, 'max_weight_g' => 1799, 'rate_per_kg' => 11.0]);
            $scheme->rates()->create(['min_weight_g' => 1800, 'max_weight_g' => 2499, 'rate_per_kg' => 13.5]);
            $scheme->rates()->create(['min_weight_g' => 2500, 'max_weight_g' => 3500, 'rate_per_kg' => 15.0]);
        }

        $shed1 = PoultryShed::where('shed_name', 'Awash Broiler House 1')->firstOrFail();
        $shed2 = PoultryShed::where('shed_name', 'Awash Broiler House 2')->firstOrFail();
        $shed3 = PoultryShed::where('shed_name', 'Awash Broiler House 3')->firstOrFail();

        $batch1 = PoultryBatch::create([
            'shed_id' => $shed1->id,
            'breed_id' => $cobb->id,
            'start_date' => now()->subDays(28)->toDateString(),
            'initial_bird_count' => 20000,
            'flock_source' => 'Owned',
        ]);
        $batch2 = PoultryBatch::create([
            'shed_id' => $shed2->id,
            'breed_id' => $ross->id,
            'start_date' => now()->subDays(14)->toDateString(),
            'initial_bird_count' => 18000,
            'flock_source' => 'Owned',
        ]);
        $batch3 = PoultryBatch::create([
            'shed_id' => $shed3->id,
            'breed_id' => $cobb->id,
            'start_date' => now()->subDays(35)->toDateString(),
            'initial_bird_count' => 10000,
            'flock_source' => 'Contract',
            'farmer_id' => $farmer->id,
            'growing_charge_scheme_id' => $scheme->id,
        ]);

        // Close first vaccination due for Batch 1
        if ($firstDue = $batch1->vaccinationDues()->first()) {
            $vac = PoultryVaccinationRecord::create([
                'batch_id' => $batch1->id,
                'vaccination_due_id' => $firstDue->id,
                'vaccination_date' => now()->subDays(27)->toDateString(),
                'vaccine_name' => $firstDue->vaccine_name,
                'route' => $firstDue->route,
                'dosage' => $firstDue->dosage,
                'administered_by' => 'Dr. Abebe T.',
            ]);
            $vac->submit();
        }

        $starter = Item::where('item_code', 'BIF-FEED-STARTER')->firstOrFail();
        $bagUom = Uom::where('uom_name', 'Bag')->firstOrFail();

        // Past & Today Daily Logs
        $log1Prev = PoultryDailyLog::create([
            'batch_id' => $batch1->id,
            'log_date' => now()->subDay()->toDateString(),
            'cull_count' => 4,
            'feed_item_id' => $starter->id,
            'feed_uom_id' => $bagUom->id,
            'feed_qty' => 25,
            'average_body_weight_g' => 1510,
        ]);
        $log1Prev->mortalityEntries()->create(['cause' => 'Heat Stress', 'count' => 12]);
        $log1Prev->expenses()->create(['description' => 'Awash House 1 Cooling & Litter', 'amount' => 1850]);
        $log1Prev->submit();

        $log1Today = PoultryDailyLog::create([
            'batch_id' => $batch1->id,
            'log_date' => now()->toDateString(),
            'cull_count' => 3,
            'feed_item_id' => $starter->id,
            'feed_uom_id' => $bagUom->id,
            'feed_qty' => 28,
            'average_body_weight_g' => 1560,
        ]);
        $log1Today->mortalityEntries()->create(['cause' => 'Disease', 'count' => 9]);
        $log1Today->eggEntries()->create(['grade' => 'Table Egg', 'production_count' => 1800]);
        $log1Today->eggEntries()->create(['grade' => 'Cracked Egg', 'production_count' => 45]);
        $log1Today->submit();

        $log2Today = PoultryDailyLog::create([
            'batch_id' => $batch2->id,
            'log_date' => now()->toDateString(),
            'cull_count' => 2,
            'feed_item_id' => $starter->id,
            'feed_consumed_kg' => 850,
            'average_body_weight_g' => 475,
        ]);
        $log2Today->mortalityEntries()->create(['cause' => 'Heat Stress', 'count' => 6]);
        $log2Today->submit();

        $log3Today = PoultryDailyLog::create([
            'batch_id' => $batch3->id,
            'log_date' => now()->toDateString(),
            'cull_count' => 1,
            'feed_item_id' => $starter->id,
            'feed_consumed_kg' => 1450,
            'average_body_weight_g' => 2250,
        ]);
        $log3Today->mortalityEntries()->create(['cause' => 'Other', 'count' => 4]);
        $log3Today->submit();

        $batch3->fresh()->calculateGrowingCharge();

        // Feed Mill Formulas, BOMs & Work Order
        $feedWh = Warehouse::where('warehouse_name', 'Awash Feed Mill Store')->firstOrFail();
        $maize = Item::where('item_code', 'RAW-MAIZE')->firstOrFail();
        $soya = Item::where('item_code', 'RAW-SOYA')->firstOrFail();
        $premix = Item::where('item_code', 'RAW-PREMIX')->firstOrFail();
        $grower = Item::where('item_code', 'BIF-FEED-GROWER')->firstOrFail();

        $fStarter = PoultryFeedFormula::create([
            'feed_name' => 'Birnihigo Broiler Starter 100kg',
            'feed_item_id' => $starter->id,
            'batch_size_kg' => 100,
            'is_active' => true,
        ]);
        $fStarter->ingredients()->create(['raw_material_id' => $maize->id, 'category' => 'Raw Material', 'quantity_kg' => 58]);
        $fStarter->ingredients()->create(['raw_material_id' => $soya->id, 'category' => 'Raw Material', 'quantity_kg' => 38]);
        $fStarter->ingredients()->create(['raw_material_id' => $premix->id, 'category' => 'Medicine / Additive', 'quantity_kg' => 4]);
        $fStarter->nutrients()->create(['nutrient_name' => 'Crude Protein', 'value' => 22.5, 'unit' => '%']);
        $fStarter->createOrUpdateBom();

        $fGrower = PoultryFeedFormula::create([
            'feed_name' => 'Birnihigo Broiler Grower 100kg',
            'feed_item_id' => $grower->id,
            'batch_size_kg' => 100,
            'is_active' => true,
        ]);
        $fGrower->ingredients()->create(['raw_material_id' => $maize->id, 'category' => 'Raw Material', 'quantity_kg' => 64]);
        $fGrower->ingredients()->create(['raw_material_id' => $soya->id, 'category' => 'Raw Material', 'quantity_kg' => 32]);
        $fGrower->ingredients()->create(['raw_material_id' => $premix->id, 'category' => 'Medicine / Additive', 'quantity_kg' => 4]);
        $fGrower->nutrients()->create(['nutrient_name' => 'Crude Protein', 'value' => 20.0, 'unit' => '%']);
        $fGrower->createOrUpdateBom();

        $feedProd = PoultryFeedProduction::create([
            'formula_id' => $fGrower->id,
            'production_date' => now()->toDateString(),
            'planned_batches' => 30,
            'actual_output_kg' => 2960,
        ]);
        $wo = $feedProd->createWorkOrder($feedWh->id, $feedWh->id);
        $wo->complete();

        // Hatchery & Chick Transfer
        $hatchery = PoultryHatchery::where('hatchery_name', 'Awash Sebat Hatchery')->firstOrFail();
        $hatch = PoultryHatch::create([
            'hatchery_id' => $hatchery->id,
            'status' => 'Closed',
            'schedule_date' => now()->subDays(30)->toDateString(),
            'setting_date' => now()->subDays(29)->toDateString(),
            'hatch_date' => now()->subDays(8)->toDateString(),
            'eggs_set' => 45000,
            'standard_hatchability_pct' => 86,
            'actual_chicks' => 38700,
        ]);
        PoultryChickTransfer::create([
            'hatch_id' => $hatch->id,
            'batch_id' => $batch1->id,
            'transfer_date' => now()->subDays(7)->toDateString(),
            'quantity' => 20000,
        ])->submit();

        // Egg Sale
        $customer = Customer::where('customer_name', 'Addis Ababa Hospitality Group')->firstOrFail();
        $eggSale = PoultryEggSale::create([
            'batch_id' => $batch1->id,
            'customer_id' => $customer->id,
            'sale_date' => now()->toDateString(),
        ]);
        $eggSale->items()->create(['grade' => 'Table Egg', 'quantity' => 1200, 'rate' => 15]);
        $eggSale->submit();

        // Meat Processing & Cold-Chain Checkpoints
        $wholeHalal = Item::where('item_code', 'BIF-WHOLE-HALAL')->firstOrFail();
        $fillet = Item::where('item_code', 'BIF-BREAST-FILLET')->firstOrFail();
        $coldWh = Warehouse::where('warehouse_name', 'Awash Broiler Cold Store')->firstOrFail();

        $proc = PoultryProcessingBatch::create([
            'batch_id' => $batch3->id,
            'processing_date' => now()->toDateString(),
            'facility_location' => 'Awash Sebat Processing Line (2,000+ birds/hr)',
            'birds_processed' => 5000,
            'live_weight_kg' => 11250,
            'halal_certified' => true,
            'halal_certificate_no' => 'ETH-HALAL-2026-084',
            'haccp_cleared' => true,
            'chill_temperature_c' => -19.2,
        ]);
        $proc->outputs()->create([
            'item_id' => $wholeHalal->id,
            'product_form' => 'Whole Bird',
            'packaging_type' => 'Vacuum-Sealed',
            'weight_kg' => 6200,
            'package_count' => 4100,
            'target_warehouse_id' => $coldWh->id,
        ]);
        $proc->outputs()->create([
            'item_id' => $fillet->id,
            'product_form' => 'Fillet',
            'packaging_type' => 'Blast-Frozen Carton',
            'weight_kg' => 1850,
            'package_count' => 370,
            'target_warehouse_id' => $coldWh->id,
        ]);
        $proc->submit();

        PoultryColdChainCheckpoint::create([
            'processing_batch_id' => $proc->id,
            'stage' => 'Blast Freezing',
            'location' => 'Awash Sebat Blast Freezer #1',
            'vehicle_or_chamber' => 'Chamber BF-01',
            'temperature_c' => -19.5,
            'target_max_temp_c' => -18.0,
            'seal_number' => 'BIF-SEAL-901',
        ]);
        PoultryColdChainCheckpoint::create([
            'processing_batch_id' => $proc->id,
            'stage' => 'In Transit',
            'location' => 'Awash -> Addis Ababa Corridor',
            'vehicle_or_chamber' => 'Reefer Truck ET-3-44812',
            'temperature_c' => -18.4,
            'target_max_temp_c' => -18.0,
            'seal_number' => 'BIF-SEAL-901',
        ]);

        // Organic Fertilizer
        $fertItem = Item::where('item_code', 'BIF-FERT-ORGANIC')->firstOrFail();
        $fertWh = Warehouse::where('warehouse_name', 'Awash Organic Fertilizer Store')->firstOrFail();

        PoultryOrganicFertilizer::create([
            'batch_id' => $batch3->id,
            'collection_date' => now()->toDateString(),
            'status' => 'Bagged',
            'raw_litter_kg' => 4200,
            'processed_fertilizer_kg' => 2600,
            'moisture_pct' => 14.5,
            'fertilizer_item_id' => $fertItem->id,
            'target_warehouse_id' => $fertWh->id,
        ])->submit();
    }
}
