<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poultry_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('eggs_per_tray')->default(30);
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('operations_site')->default('Awash Sebat, Afar Region');
            $table->string('liaison_office')->default('Garad Building, Kazanchis, Addis Ababa');
            $table->integer('hatchery_capacity_eggs')->default(115000);
            $table->decimal('feed_mill_capacity_tph', 8, 2)->default(6);
            $table->integer('processing_capacity_bph')->default(2000);
            $table->string('halal_certification_body')->nullable();
            $table->string('haccp_certification_ref')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_sheds', function (Blueprint $table) {
            $table->id();
            $table->string('shed_name')->unique();
            $table->integer('capacity')->default(0);
            $table->string('location')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('default_feed_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('poultry_breeds', function (Blueprint $table) {
            $table->id();
            $table->string('breed_name')->unique();
            $table->string('breed_type')->default('Broiler');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_benchmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('breed_id')->constrained('poultry_breeds')->cascadeOnDelete();
            $table->integer('age_in_days');
            $table->decimal('standard_mortality_pct', 8, 4)->default(0);
            $table->decimal('standard_feed_per_bird_g', 10, 4)->default(0);
            $table->decimal('standard_body_weight_g', 10, 4)->default(0);
            $table->timestamps();
            $table->unique(['breed_id', 'age_in_days']);
        });

        Schema::create('poultry_farmers', function (Blueprint $table) {
            $table->id();
            $table->string('farmer_name')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('poultry_growing_charge_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('scheme_name')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('poultry_growing_charge_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheme_id')->constrained('poultry_growing_charge_schemes')->cascadeOnDelete();
            $table->decimal('min_weight_g', 10, 2)->default(0);
            $table->decimal('max_weight_g', 10, 2)->default(0);
            $table->decimal('rate_per_kg', 12, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('poultry_batches', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('shed_id')->constrained('poultry_sheds');
            $table->foreignId('breed_id')->constrained('poultry_breeds');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status')->default('Active');
            $table->string('flock_source')->default('Owned');
            $table->foreignId('farmer_id')->nullable()->constrained('poultry_farmers')->nullOnDelete();
            $table->foreignId('growing_charge_scheme_id')->nullable()->constrained('poultry_growing_charge_schemes')->nullOnDelete();
            $table->decimal('growing_charge_amount', 14, 4)->default(0);
            $table->integer('initial_bird_count');
            $table->integer('current_bird_count')->default(0);
            $table->integer('total_mortality')->default(0);
            $table->decimal('cumulative_feed_kg', 14, 4)->default(0);
            $table->decimal('fcr', 10, 4)->default(0);
            $table->decimal('cfcr', 10, 4)->default(0);
            $table->foreignId('feed_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_daily_logs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('batch_id')->constrained('poultry_batches');
            $table->date('log_date');
            $table->integer('mortality_count')->default(0);
            $table->integer('cull_count')->default(0);
            $table->decimal('daily_mortality_pct', 8, 4)->default(0);
            $table->foreignId('feed_item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->foreignId('feed_uom_id')->nullable()->constrained('uoms')->nullOnDelete();
            $table->decimal('feed_qty', 14, 4)->nullable();
            $table->decimal('feed_consumed_kg', 14, 4)->default(0);
            $table->decimal('feed_per_bird_g', 10, 4)->default(0);
            $table->decimal('average_body_weight_g', 10, 4)->nullable();
            $table->integer('total_eggs_produced')->default(0);
            $table->decimal('hdep_percent', 8, 4)->default(0);
            $table->decimal('damage_pct', 8, 4)->default(0);
            $table->decimal('total_expenses', 14, 4)->default(0);
            $table->decimal('std_mortality_pct', 8, 4)->nullable();
            $table->decimal('std_feed_per_bird_g', 10, 4)->nullable();
            $table->decimal('std_body_weight_g', 10, 4)->nullable();
            $table->foreignId('stock_entry_id')->nullable()->constrained('stock_entries')->nullOnDelete();
            $table->tinyInteger('docstatus')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['batch_id', 'log_date']);
        });

        Schema::create('poultry_daily_log_mortality_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_log_id')->constrained('poultry_daily_logs')->cascadeOnDelete();
            $table->string('cause');
            $table->integer('count')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_daily_log_egg_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_log_id')->constrained('poultry_daily_logs')->cascadeOnDelete();
            $table->string('grade');
            $table->integer('opening_count')->default(0);
            $table->integer('production_count')->default(0);
            $table->integer('closing_count')->default(0);
            $table->decimal('trays', 10, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('poultry_daily_log_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_log_id')->constrained('poultry_daily_logs')->cascadeOnDelete();
            $table->string('description');
            $table->decimal('amount', 14, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('poultry_vaccination_schedule_templates', function (Blueprint $table) {
            $table->id();
            $table->string('template_name')->unique();
            $table->foreignId('breed_id')->constrained('poultry_breeds');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('poultry_vaccination_schedule_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('poultry_vaccination_schedule_templates')->cascadeOnDelete();
            $table->integer('age_in_days');
            $table->string('vaccine_name');
            $table->string('route')->nullable();
            $table->string('dosage')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_vaccination_dues', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('batch_id')->constrained('poultry_batches')->cascadeOnDelete();
            $table->date('due_date');
            $table->string('vaccine_name');
            $table->string('route')->nullable();
            $table->string('dosage')->nullable();
            $table->string('status')->default('Pending');
            $table->timestamps();
        });

        Schema::create('poultry_vaccination_records', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('batch_id')->constrained('poultry_batches');
            $table->foreignId('vaccination_due_id')->nullable()->constrained('poultry_vaccination_dues')->nullOnDelete();
            $table->date('vaccination_date');
            $table->string('vaccine_name');
            $table->string('route')->nullable();
            $table->string('dosage')->nullable();
            $table->string('administered_by')->nullable();
            $table->tinyInteger('docstatus')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_feed_formulas', function (Blueprint $table) {
            $table->id();
            $table->string('feed_name')->unique();
            $table->foreignId('feed_item_id')->constrained('items');
            $table->decimal('batch_size_kg', 14, 4);
            $table->boolean('is_active')->default(true);
            $table->foreignId('bom_id')->nullable()->constrained('boms')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('poultry_feed_formula_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formula_id')->constrained('poultry_feed_formulas')->cascadeOnDelete();
            $table->foreignId('raw_material_id')->constrained('items');
            $table->string('category')->default('Raw Material');
            $table->decimal('quantity_kg', 14, 4);
            $table->decimal('percentage', 8, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('poultry_feed_formula_nutrients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formula_id')->constrained('poultry_feed_formulas')->cascadeOnDelete();
            $table->string('nutrient_name');
            $table->decimal('value', 12, 4);
            $table->string('unit')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_feed_productions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('formula_id')->constrained('poultry_feed_formulas');
            $table->date('production_date');
            $table->decimal('planned_batches', 10, 2)->default(1);
            $table->decimal('planned_qty_kg', 14, 4)->default(0);
            $table->decimal('actual_output_kg', 14, 4)->nullable();
            $table->decimal('yield_percent', 8, 4)->nullable();
            $table->foreignId('work_order_id')->nullable()->constrained('work_orders')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('poultry_hatcheries', function (Blueprint $table) {
            $table->id();
            $table->string('hatchery_name')->unique();
            $table->string('location')->nullable();
            $table->integer('capacity_eggs')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('poultry_hatches', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('hatchery_id')->constrained('poultry_hatcheries');
            $table->string('status')->default('Scheduled');
            $table->date('schedule_date');
            $table->date('setting_date')->nullable();
            $table->date('candling_date')->nullable();
            $table->date('transfer_date')->nullable();
            $table->date('hatch_date')->nullable();
            $table->integer('eggs_set');
            $table->decimal('standard_hatchability_pct', 8, 4)->nullable();
            $table->integer('estimated_chicks')->nullable();
            $table->integer('actual_chicks')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_chick_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('hatch_id')->constrained('poultry_hatches');
            $table->foreignId('batch_id')->constrained('poultry_batches');
            $table->date('transfer_date');
            $table->integer('quantity');
            $table->tinyInteger('docstatus')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_egg_sales', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('batch_id')->constrained('poultry_batches');
            $table->foreignId('customer_id')->constrained('customers');
            $table->date('sale_date');
            $table->decimal('total_amount', 16, 4)->default(0);
            $table->tinyInteger('docstatus')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_egg_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('egg_sale_id')->constrained('poultry_egg_sales')->cascadeOnDelete();
            $table->string('grade');
            $table->integer('quantity');
            $table->decimal('rate', 14, 4)->default(0);
            $table->decimal('amount', 16, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('poultry_processing_batches', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('batch_id')->constrained('poultry_batches');
            $table->date('processing_date');
            $table->string('facility_location')->default('Awash Sebat Processing Line');
            $table->integer('birds_processed');
            $table->decimal('live_weight_kg', 14, 4)->nullable();
            $table->decimal('total_output_kg', 14, 4)->default(0);
            $table->decimal('dressing_yield_pct', 8, 4)->default(0);
            $table->boolean('halal_certified')->default(true);
            $table->string('halal_certificate_no')->nullable();
            $table->boolean('haccp_cleared')->default(true);
            $table->decimal('chill_temperature_c', 8, 2)->default(-18);
            $table->foreignId('stock_entry_id')->nullable()->constrained('stock_entries')->nullOnDelete();
            $table->tinyInteger('docstatus')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_processing_outputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processing_batch_id')->constrained('poultry_processing_batches')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->string('product_form')->default('Whole Bird');
            $table->string('packaging_type')->default('Vacuum-Sealed');
            $table->decimal('weight_kg', 14, 4);
            $table->integer('package_count')->nullable();
            $table->foreignId('target_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('poultry_cold_chain_checkpoints', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('processing_batch_id')->constrained('poultry_processing_batches')->cascadeOnDelete();
            $table->foreignId('flock_batch_id')->nullable()->constrained('poultry_batches')->nullOnDelete();
            $table->dateTime('checkpoint_time');
            $table->string('stage')->default('Cold Storage');
            $table->string('location')->default('Awash Sebat Blast Freezer');
            $table->string('vehicle_or_chamber')->nullable();
            $table->decimal('temperature_c', 8, 2);
            $table->decimal('target_max_temp_c', 8, 2)->default(-18);
            $table->string('haccp_status')->default('Compliant');
            $table->string('seal_number')->nullable();
            $table->foreignId('inspected_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('poultry_organic_fertilizers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('batch_id')->constrained('poultry_batches');
            $table->foreignId('shed_id')->nullable()->constrained('poultry_sheds')->nullOnDelete();
            $table->date('collection_date');
            $table->string('status')->default('Collected');
            $table->decimal('raw_litter_kg', 14, 4);
            $table->decimal('processed_fertilizer_kg', 14, 4);
            $table->decimal('conversion_yield_pct', 8, 4)->default(0);
            $table->decimal('moisture_pct', 8, 4)->nullable();
            $table->foreignId('fertilizer_item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->foreignId('target_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->foreignId('stock_entry_id')->nullable()->constrained('stock_entries')->nullOnDelete();
            $table->tinyInteger('docstatus')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poultry_organic_fertilizers');
        Schema::dropIfExists('poultry_cold_chain_checkpoints');
        Schema::dropIfExists('poultry_processing_outputs');
        Schema::dropIfExists('poultry_processing_batches');
        Schema::dropIfExists('poultry_egg_sale_items');
        Schema::dropIfExists('poultry_egg_sales');
        Schema::dropIfExists('poultry_chick_transfers');
        Schema::dropIfExists('poultry_hatches');
        Schema::dropIfExists('poultry_hatcheries');
        Schema::dropIfExists('poultry_feed_productions');
        Schema::dropIfExists('poultry_feed_formula_nutrients');
        Schema::dropIfExists('poultry_feed_formula_ingredients');
        Schema::dropIfExists('poultry_feed_formulas');
        Schema::dropIfExists('poultry_vaccination_records');
        Schema::dropIfExists('poultry_vaccination_dues');
        Schema::dropIfExists('poultry_vaccination_schedule_items');
        Schema::dropIfExists('poultry_vaccination_schedule_templates');
        Schema::dropIfExists('poultry_daily_log_expenses');
        Schema::dropIfExists('poultry_daily_log_egg_entries');
        Schema::dropIfExists('poultry_daily_log_mortality_entries');
        Schema::dropIfExists('poultry_daily_logs');
        Schema::dropIfExists('poultry_batches');
        Schema::dropIfExists('poultry_growing_charge_rates');
        Schema::dropIfExists('poultry_growing_charge_schemes');
        Schema::dropIfExists('poultry_farmers');
        Schema::dropIfExists('poultry_benchmarks');
        Schema::dropIfExists('poultry_breeds');
        Schema::dropIfExists('poultry_sheds');
        Schema::dropIfExists('poultry_settings');
    }
};
