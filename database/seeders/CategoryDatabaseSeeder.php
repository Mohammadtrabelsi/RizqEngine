<?php

namespace Database\Seeders;

use App\Support\Catalogue\ProductCategories;
use Illuminate\Database\Seeder;

class CategoryDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ProductCategories::ensureExist();
    }
}
