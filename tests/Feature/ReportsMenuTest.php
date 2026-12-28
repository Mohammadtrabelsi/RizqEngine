<?php

namespace Tests\Feature;

use App\Models\User;
use App\View\Composers\NavigationComposer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class ReportsMenuTest extends TestCase
{
    use RefreshDatabase, SeedsStoreSettings;

    public function test_every_report_route_is_listed_once_in_the_grouped_menu(): void
    {
        $listed = collect(NavigationComposer::REPORT_GROUPS)->flatten()
            ->map(fn (string $slug) => $slug.'.index')->sort()->values()->all();

        $registered = collect(Route::getRoutes()->getRoutesByName())->keys()
            ->filter(fn (string $name) => str_ends_with($name, '-report.index'))->sort()->values()->all();

        $this->assertSame($registered, $listed);
    }

    public function test_reports_menu_renders_its_groups(): void
    {
        Permission::findOrCreate('access_reports', 'web');
        $this->seedStoreSettings();
        $user = User::factory()->create();
        $user->givePermissionTo('access_reports');

        $response = $this->actingAs($user)->get(route('sales-report.index'))->assertOk();

        foreach (array_keys(NavigationComposer::REPORT_GROUPS) as $group) {
            $response->assertSeeText(__('menu.report-groups.'.$group));
        }
    }
}
