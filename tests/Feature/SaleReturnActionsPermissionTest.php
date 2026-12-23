<?php

namespace Tests\Feature;

use App\Models\SaleReturn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SaleReturnActionsPermissionTest extends TestCase
{
    use RefreshDatabase;

    private function actionsFor(array $permissions): string
    {
        $user = User::factory()->create();

        foreach ($permissions as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        $this->actingAs($user);

        $saleReturn = (new SaleReturn)->forceFill(['id' => 1, 'due_amount' => 10]);

        return view('salesreturn.partials.actions', ['data' => $saleReturn])->render();
    }

    public function test_sale_return_permissions_show_every_action(): void
    {
        $html = $this->actionsFor([
            'access_sale_return_payments',
            'edit_sale_returns',
            'show_sale_returns',
            'delete_sale_returns',
        ]);

        $this->assertStringContainsString(route('sale-return-payments.index', 1), $html);
        $this->assertStringContainsString(route('sale-return-payments.create', 1), $html);
        $this->assertStringContainsString(route('sale-returns.edit', 1), $html);
        $this->assertStringContainsString(route('sale-returns.show', 1), $html);
        $this->assertStringContainsString('destroy1', $html);
    }

    public function test_sale_permissions_show_no_sale_return_action(): void
    {
        $html = $this->actionsFor([
            'access_sale_payments',
            'edit_sales',
            'show_sales',
            'delete_sales',
        ]);

        $this->assertStringNotContainsString('<a ', $html);
        $this->assertStringNotContainsString('<button', $html);
    }
}
