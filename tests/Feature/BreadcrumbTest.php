<?php

namespace Tests\Feature;

use App\Models\Warehouse;
use App\Support\Breadcrumbs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class BreadcrumbTest extends TestCase
{
    use RefreshDatabase;

    /** GET routes that render no admin page, or are the root of the trail. */
    private const WITHOUT_TRAIL = [
        'welcome', 'health', 'language.switch', 'redesign.landing', 'redesign.login', 'login', 'login.redirect',
        'password.request', 'password.reset', 'password.confirm', 'dashboard', 'home',
        'sales-purchases.chart', 'current-month.chart', 'payment-flow.chart', 'quotation.email',
        'system-status.backups.download',
    ];

    /** A page added without a Breadcrumbs::SECTIONS entry fails here. */
    public function test_every_admin_page_has_a_fully_translated_trail(): void
    {
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            $name = (string) $route->getName();

            if (! in_array('web', $route->gatherMiddleware(), true)
                || ! in_array('auth', $route->gatherMiddleware(), true)
                || ! in_array('GET', $route->methods(), true)
                || $name === ''
                || in_array($name, self::WITHOUT_TRAIL, true)
                || Str::contains($route->uri(), ['pdf', 'certificate', 'chart-data'])) {
                continue;
            }

            foreach (['en', 'fr', 'ar'] as $locale) {
                app()->setLocale($locale);
                $bound = clone $route;
                $bound->bind(request()->create('/'.preg_replace('/\{[^}]+\}/', '1', $route->uri())));
                if (str_starts_with($name, 'documentation.show')) {
                    $bound->setParameter('section', array_key_first(trans('documentation.sections')));
                }

                $trail = Breadcrumbs::forRoute($bound);

                $this->assertNotEmpty($trail, "Route [$name] has no breadcrumb.");
                $this->assertNull(end($trail)['url']);

                foreach ($trail as $crumb) {
                    $this->assertDoesNotMatchRegularExpression('/^[a-z_-]+\.[a-z_.-]+$/i', $crumb['label'], "$name ($locale)");
                }
            }

            $checked++;
        }

        $this->assertGreaterThan(80, $checked);
    }

    public function test_page_shows_the_record_between_its_section_and_the_action(): void
    {
        $warehouse = Warehouse::create(['name' => 'North depot', 'code' => 'NORTH']);

        $route = Route::getRoutes()->getByName('warehouses.edit');
        $route->bind(request()->create("/warehouses/{$warehouse->id}/edit"));

        $this->assertSame(
            ['Dashboard', 'Warehouses', 'North depot', 'Edit'],
            array_column(Breadcrumbs::forRoute($route), 'label'),
        );
    }
}
