<?php

namespace Database\Seeders;

use App\Domains\ErpCore\Services\ModulePermissionRegistry;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Item;
use App\Models\ItemGroup;
use App\Models\PoultryBreed;
use App\Models\PoultryHatchery;
use App\Models\PoultrySettings;
use App\Models\PoultryShed;
use App\Models\StockEntry;
use App\Models\Uom;
use App\Models\UomConversionFactor;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class BirnihigoSeeder extends Seeder
{
    public function run(): void
    {
        ModulePermissionRegistry::syncPermissions();

        $allPermissions = array_keys(ModulePermissionRegistry::modules());
        $roleMap = [
            'System Manager' => $allPermissions,
            'Poultry Manager' => array_values(array_diff($allPermissions, ['access:user', 'access:role'])),
            'Poultry Attendant' => ['access:poultry_batch', 'access:poultry_daily_log', 'access:poultry_shed', 'access:poultry_breed'],
            'Vaccination In-charge' => ['access:poultry_batch', 'access:poultry_vaccination_due', 'access:poultry_vaccination_record'],
            'Feed Mill Operator' => ['access:poultry_feed_formula', 'access:poultry_feed_production', 'access:item', 'access:bom', 'access:work_order'],
        ];

        foreach ($roleMap as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            if ($role->permissions()->count() === 0) {
                $role->syncPermissions($perms);
            }
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@birnihigofarms.com'],
            ['name' => 'Birnihigo Admin', 'password' => Hash::make('birnihigo123')]
        );
        $admin->assignRole('System Manager');

        $company = Company::firstOrCreate(
            ['company_name' => 'Birnihigo Integrated Farms PLC'],
            ['abbr' => 'BIF', 'default_currency' => 'ETB', 'country' => 'Ethiopia']
        );

        $kg = Uom::firstOrCreate(['uom_name' => 'Kg']);
        $nos = Uom::firstOrCreate(['uom_name' => 'Nos'], ['must_be_whole_number' => true]);
        $bag = Uom::firstOrCreate(['uom_name' => 'Bag']);
        $tray = Uom::firstOrCreate(['uom_name' => 'Tray']);

        UomConversionFactor::firstOrCreate(
            ['item_id' => null, 'from_uom_id' => $bag->id, 'to_uom_id' => $kg->id],
            ['value' => 50]
        );
        UomConversionFactor::firstOrCreate(
            ['item_id' => null, 'from_uom_id' => $tray->id, 'to_uom_id' => $nos->id],
            ['value' => 30]
        );

        $allGroups = ItemGroup::firstOrCreate(['item_group_name' => 'All Item Groups'], ['is_group' => true]);
        $bifGroup = ItemGroup::firstOrCreate(
            ['item_group_name' => 'Birnihigo Poultry Products'],
            ['parent_item_group_id' => $allGroups->id, 'is_group' => false]
        );
        $rawGroup = ItemGroup::firstOrCreate(
            ['item_group_name' => 'Feed Raw Materials'],
            ['parent_item_group_id' => $allGroups->id, 'is_group' => false]
        );

        $warehouses = [];
        foreach ([
            'Awash Feed Mill Store',
            'Awash Broiler Cold Store',
            'Awash Hatchery Store',
            'Awash Organic Fertilizer Store',
            'Addis Ababa Distribution Hub',
        ] as $whName) {
            $warehouses[$whName] = Warehouse::firstOrCreate(
                ['full_name' => "{$whName} - {$company->abbr}"],
                ['warehouse_name' => $whName, 'company_id' => $company->id]
            );
        }

        $items = [
            ['BIF-WHOLE-HALAL', 'Whole Broiler Chicken (Halal)', $bifGroup->id, $kg->id, 380],
            ['BIF-BREAST-FILLET', 'Broiler Breast Fillet (Vacuum-Sealed)', $bifGroup->id, $kg->id, 520],
            ['BIF-DRUMSTICKS', 'Broiler Drumsticks (Blast-Frozen)', $bifGroup->id, $kg->id, 410],
            ['BIF-DOC-BROILER', 'Day-Old Broiler Chicks', $bifGroup->id, $nos->id, 85],
            ['BIF-FEED-STARTER', 'Birnihigo Starter Crumble Feed', $bifGroup->id, $kg->id, 65],
            ['BIF-FEED-GROWER', 'Birnihigo Grower Pellet Feed', $bifGroup->id, $kg->id, 60],
            ['BIF-FEED-FINISHER', 'Birnihigo Finisher Pellet Feed', $bifGroup->id, $kg->id, 58],
            ['BIF-FERT-ORGANIC', 'Birnihigo Organic Poultry Litter Fertilizer', $bifGroup->id, $kg->id, 18],
            ['RAW-MAIZE', 'Yellow Maize Grain', $rawGroup->id, $kg->id, 42],
            ['RAW-SOYA', 'Soybean Meal', $rawGroup->id, $kg->id, 78],
            ['RAW-PREMIX', 'Broiler Vitamin-Mineral Premix', $rawGroup->id, $kg->id, 240],
        ];
        $itemModels = [];
        foreach ($items as [$code, $name, $groupId, $uomId, $rate]) {
            $itemModels[$code] = Item::firstOrCreate(
                ['item_code' => $code],
                [
                    'item_name' => $name,
                    'item_group_id' => $groupId,
                    'stock_uom_id' => $uomId,
                    'is_stock_item' => true,
                    'valuation_rate' => $rate,
                ]
            );
        }

        if (StockEntry::count() === 0) {
            $opening = StockEntry::create([
                'stock_entry_type' => 'Material Receipt',
                'company_id' => $company->id,
                'posting_date' => now()->toDateString(),
                'remarks' => 'Birnihigo opening feed mill & raw material stock',
            ]);
            foreach (['BIF-FEED-STARTER' => 10000, 'RAW-MAIZE' => 25000, 'RAW-SOYA' => 15000, 'RAW-PREMIX' => 2000] as $code => $qty) {
                $opening->items()->create([
                    'item_id' => $itemModels[$code]->id,
                    't_warehouse_id' => $warehouses['Awash Feed Mill Store']->id,
                    'qty' => $qty,
                    'basic_rate' => $itemModels[$code]->valuation_rate,
                ]);
            }
            StockService::submit($opening);
        }

        PoultryHatchery::firstOrCreate(
            ['hatchery_name' => 'Awash Sebat Hatchery'],
            ['location' => 'Awash Sebat, Afar Region', 'capacity_eggs' => 115000, 'is_active' => true]
        );

        for ($i = 1; $i <= 4; $i++) {
            PoultryShed::firstOrCreate(
                ['shed_name' => "Awash Broiler House {$i}"],
                [
                    'capacity' => 25000,
                    'location' => 'Awash Sebat, Afar Region',
                    'default_feed_warehouse_id' => $warehouses['Awash Feed Mill Store']->id,
                    'is_active' => true,
                ]
            );
        }

        foreach (['Cobb 500', 'Ross 308'] as $breedName) {
            PoultryBreed::firstOrCreate(['breed_name' => $breedName], ['breed_type' => 'Broiler']);
        }

        Customer::firstOrCreate(
            ['customer_name' => 'Addis Ababa Hospitality Group'],
            ['customer_type' => 'Company', 'phone' => '+251 990 555 111', 'address' => 'Bole, Addis Ababa', 'is_active' => true]
        );

        PoultrySettings::updateOrCreate(
            ['id' => 1],
            [
                'eggs_per_tray' => 30,
                'company_id' => $company->id,
                'operations_site' => 'Awash Sebat, Afar Region',
                'liaison_office' => 'Garad Building, Kazanchis, Addis Ababa',
                'hatchery_capacity_eggs' => 115000,
                'feed_mill_capacity_tph' => 6,
                'processing_capacity_bph' => 2000,
            ]
        );
    }
}
