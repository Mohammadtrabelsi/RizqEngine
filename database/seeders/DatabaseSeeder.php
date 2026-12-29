<?php

namespace Database\Seeders;

use Database\Seeders\LeBonPlan\ProductSeeder;
use Database\Seeders\LeBonPlan\SupplierSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Only the super admin account, roles/permissions and base
        // configuration are seeded. A fresh install starts with an empty
        // catalogue, address book and no demo transactions; the business
        // loads its own data through the CSV import screens (example files
        // ship in storage/app/import-examples).
        $this->call(PermissionsTableSeeder::class);
        $this->call(SuperUserSeeder::class);
        $this->call(RoleUsersSeeder::class);
        $this->call(CurrencyDatabaseSeeder::class);
        $this->call(TaxDatabaseSeeder::class);
        $this->call(SettingDatabaseSeeder::class);
        $this->call(UnitDatabaseSeeder::class);
        $this->call(WarehouseDatabaseSeeder::class);
        $this->call(ExpenseCategoryDatabaseSeeder::class);

        // Catalogue and address book (Le Bon Plan suppliers and products). Categories and suppliers are
        // seeded before products, which reference them by foreign key.
        $this->call(CategoryDatabaseSeeder::class);
        $this->call(SupplierSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(CustomerDatabaseSeeder::class);
        $this->call(DriverDatabaseSeeder::class);
        $this->call(VehicleDatabaseSeeder::class);

        // Demo transactions: customer orders (Bon de Commande → Commande →
        // Bon de Livraison) covering every status, plus supplier purchase
        // orders. Depends on the catalogue and address book above.
        $this->call(OrdersWorkflowDatabaseSeeder::class);

        // Alert the admins about anything loaded with missing information.
        Artisan::call('data:check');
    }
}
