<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MenuVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_people_menu_only_links_what_the_user_may_access(): void
    {
        Permission::findOrCreate('access_customers', 'web');

        $user = User::factory()->create();
        $user->givePermissionTo('access_customers');

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            // Each link in the People group follows its own permission.
            ->assertSee(__('nav.group.people'))
            ->assertSee(route('customers.index'), false)
            ->assertDontSee(route('suppliers.index'), false);
    }
}
