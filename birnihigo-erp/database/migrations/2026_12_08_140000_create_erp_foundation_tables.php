<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->unique();
            $table->string('abbr', 16)->unique();
            $table->string('default_currency', 8)->default('ETB');
            $table->string('country')->default('Ethiopia');
            $table->timestamps();
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name')->unique();
            $table->string('customer_type')->default('Company');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('tax_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('uoms', function (Blueprint $table) {
            $table->id();
            $table->string('uom_name')->unique();
            $table->boolean('must_be_whole_number')->default(false);
            $table->timestamps();
        });

        Schema::create('item_groups', function (Blueprint $table) {
            $table->id();
            $table->string('item_group_name')->unique();
            $table->foreignId('parent_item_group_id')->nullable()->constrained('item_groups')->nullOnDelete();
            $table->boolean('is_group')->default(false);
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique();
            $table->string('item_name');
            $table->foreignId('item_group_id')->constrained('item_groups');
            $table->foreignId('stock_uom_id')->constrained('uoms');
            $table->boolean('is_stock_item')->default(true);
            $table->decimal('valuation_rate', 14, 4)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('uom_conversion_factors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->nullable()->constrained('items')->cascadeOnDelete();
            $table->foreignId('from_uom_id')->constrained('uoms');
            $table->foreignId('to_uom_id')->constrained('uoms');
            $table->decimal('value', 14, 6);
            $table->timestamps();
            $table->unique(['item_id', 'from_uom_id', 'to_uom_id'], 'uom_conv_unique');
        });

        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('warehouse_name');
            $table->string('full_name')->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('parent_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->string('warehouse_type')->nullable();
            $table->boolean('is_group')->default(false);
            $table->timestamps();
        });

        Schema::create('bins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->decimal('actual_qty', 14, 4)->default(0);
            $table->decimal('valuation_rate', 14, 4)->default(0);
            $table->decimal('stock_value', 16, 4)->default(0);
            $table->timestamps();
            $table->unique(['item_id', 'warehouse_id']);
        });

        Schema::create('boms', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('company_id')->constrained('companies');
            $table->decimal('quantity', 14, 4)->default(1);
            $table->foreignId('uom_id')->nullable()->constrained('uoms');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(true);
            $table->decimal('total_cost', 16, 4)->default(0);
            $table->tinyInteger('docstatus')->default(1);
            $table->timestamps();
        });

        Schema::create('bom_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bom_id')->constrained('boms')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->decimal('qty', 14, 4);
            $table->foreignId('uom_id')->nullable()->constrained('uoms');
            $table->decimal('rate', 14, 4)->default(0);
            $table->decimal('amount', 16, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignId('production_item_id')->constrained('items');
            $table->foreignId('bom_id')->constrained('boms');
            $table->foreignId('company_id')->constrained('companies');
            $table->decimal('qty', 14, 4);
            $table->decimal('produced_qty', 14, 4)->default(0);
            $table->foreignId('source_warehouse_id')->nullable()->constrained('warehouses');
            $table->foreignId('target_warehouse_id')->nullable()->constrained('warehouses');
            $table->dateTime('planned_start_date')->nullable();
            $table->string('status')->default('Draft');
            $table->tinyInteger('docstatus')->default(0);
            $table->timestamps();
        });

        Schema::create('stock_entries', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('stock_entry_type');
            $table->foreignId('company_id')->constrained('companies');
            $table->date('posting_date');
            $table->foreignId('work_order_id')->nullable()->constrained('work_orders')->nullOnDelete();
            $table->tinyInteger('docstatus')->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_entry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_entry_id')->constrained('stock_entries')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('s_warehouse_id')->nullable()->constrained('warehouses');
            $table->foreignId('t_warehouse_id')->nullable()->constrained('warehouses');
            $table->decimal('qty', 14, 4);
            $table->foreignId('uom_id')->nullable()->constrained('uoms');
            $table->decimal('conversion_factor', 14, 6)->default(1);
            $table->decimal('stock_qty', 14, 4)->default(0);
            $table->decimal('basic_rate', 14, 4)->default(0);
            $table->decimal('amount', 16, 4)->default(0);
            $table->boolean('allow_zero_valuation_rate')->default(false);
            $table->boolean('is_finished_item')->default(false);
            $table->timestamps();
        });

        Schema::create('stock_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->foreignId('stock_entry_id')->constrained('stock_entries')->cascadeOnDelete();
            $table->date('posting_date');
            $table->decimal('actual_qty', 14, 4);
            $table->decimal('qty_after_transaction', 14, 4);
            $table->decimal('incoming_rate', 14, 4)->default(0);
            $table->decimal('valuation_rate', 14, 4)->default(0);
            $table->decimal('stock_value', 16, 4)->default(0);
            $table->boolean('is_cancelled')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_ledger_entries');
        Schema::dropIfExists('stock_entry_items');
        Schema::dropIfExists('stock_entries');
        Schema::dropIfExists('work_orders');
        Schema::dropIfExists('bom_items');
        Schema::dropIfExists('boms');
        Schema::dropIfExists('bins');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('uom_conversion_factors');
        Schema::dropIfExists('items');
        Schema::dropIfExists('item_groups');
        Schema::dropIfExists('uoms');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('companies');
    }
};
