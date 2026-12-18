<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GlobalCheckCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_outputs_a_json_report_with_all_groups(): void
    {
        \Artisan::call('rizq:check', ['--json' => true]);
        $data = json_decode(\Artisan::output(), true);

        $this->assertIsArray($data);
        $groups = collect($data['checks'])->pluck('group')->unique()->all();
        $this->assertEqualsCanonicalizing(['Configuration', 'Database', 'Storage', 'Stock', 'Sales'], $groups);
    }

    public function test_it_fails_when_stock_is_negative(): void
    {
        $category = DB::table('categories')->insertGetId([
            'category_code' => 'T1', 'category_name' => 'Test', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('products')->insert([
            'category_id' => $category, 'product_name' => 'Broken', 'product_code' => 'B1',
            'product_quantity' => -3, 'product_cost' => 1, 'product_price' => 2, 'product_stock_alert' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        \Artisan::call('rizq:check', ['--json' => true]);
        $data = json_decode(\Artisan::output(), true);

        $row = collect($data['checks'])->firstWhere('name', 'Negative quantities');
        $this->assertSame('fail', $row['status']);
        $this->assertFalse($data['healthy']);
    }
}
