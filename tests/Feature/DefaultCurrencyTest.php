<?php

namespace Tests\Feature;

use App\Livewire\Currencies\CurrencyIndex;
use App\Models\Currency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class DefaultCurrencyTest extends TestCase
{
    use RefreshDatabase, SeedsStoreSettings;

    private function userWith(array $permissions): User
    {
        $user = User::factory()->create();

        foreach ($permissions as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission));
        }

        return $user;
    }

    private function euro(): Currency
    {
        return Currency::create([
            'currency_name' => 'Euro', 'code' => 'EUR', 'symbol' => '€',
            'thousand_separator' => '.', 'decimal_separator' => ',',
        ]);
    }

    public function test_an_admin_can_choose_the_default_currency(): void
    {
        $this->seedStoreSettings();
        $euro = $this->euro();
        $this->assertStringNotContainsString('€', format_currency(5));

        Livewire::actingAs($this->userWith(['access_currencies', 'access_settings']))
            ->test(CurrencyIndex::class)
            ->call('setDefault', $euro->id)
            ->assertHasNoErrors();

        $this->assertDatabaseHas('settings', ['default_currency_id' => $euro->id]);
        $this->assertStringContainsString('€', format_currency(5));
    }

    public function test_changing_the_default_requires_settings_access(): void
    {
        $this->seedStoreSettings();
        $euro = $this->euro();

        Livewire::actingAs($this->userWith(['access_currencies']))
            ->test(CurrencyIndex::class)
            ->call('setDefault', $euro->id)
            ->assertForbidden();

        $this->assertDatabaseMissing('settings', ['default_currency_id' => $euro->id]);
    }

    public function test_the_default_currency_cannot_be_deleted(): void
    {
        $this->seedStoreSettings();
        $euro = $this->euro();

        Livewire::actingAs($this->userWith(['access_currencies', 'access_settings', 'delete_currencies']))
            ->test(CurrencyIndex::class)
            ->call('setDefault', $euro->id)
            ->call('delete', $euro->id)
            ->assertHasErrors('currency');

        $this->assertDatabaseHas('currencies', ['id' => $euro->id]);
    }
}
