<?php

namespace Tests\Feature;

use App\Livewire\Reports\HighStockReport;
use App\Livewire\Reports\ProfitLossReport;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use App\Notifications\AdminEventNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class AdminNotificationTest extends TestCase
{
    use RefreshDatabase;
    use SeedsStoreSettings;

    private User $admin;

    private User $clerk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedStoreSettings();
        Permission::findOrCreate('access_settings', 'web');
        Permission::findOrCreate('show_notifications', 'web');

        $this->admin = User::factory()->create(['is_active' => 1]);
        $this->admin->assignRole(Role::findOrCreate('Admin', 'web'));
        $this->admin->givePermissionTo(['access_settings', 'show_notifications']);

        $this->clerk = User::factory()->create(['is_active' => 1]);
    }

    public function test_admins_are_notified_of_create_update_and_delete(): void
    {
        $this->actingAs($this->clerk);

        $category = Category::create(['category_code' => 'C1', 'category_name' => 'Drinks']);
        $category->update(['category_name' => 'Juices']);
        $category->delete();

        $this->assertEqualsCanonicalizing(
            ['created', 'updated', 'deleted'],
            $this->admin->notifications()->get()->pluck('data.event')->all()
        );
        $this->assertSame(0, $this->clerk->notifications()->count());
    }

    public function test_a_disabled_type_sends_nothing_while_others_still_do(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('settings.notifications.update'), ['notification_types' => ['suppliers']])
            ->assertRedirect(route('settings.notifications'));

        Category::create(['category_code' => 'C2', 'category_name' => 'Snacks']);
        Supplier::factory()->create();

        $this->assertSame(['suppliers'], $this->admin->notifications()->get()->pluck('data.category')->all());
    }

    public function test_every_type_can_be_switched_off(): void
    {
        $this->actingAs($this->admin)->patch(route('settings.notifications.update'), []);

        Category::create(['category_code' => 'C3', 'category_name' => 'Bread']);

        $this->assertSame(0, $this->admin->notifications()->count());
    }

    public function test_generating_a_report_notifies_admins(): void
    {
        $this->actingAs($this->clerk);

        Livewire::test(ProfitLossReport::class)
            ->set('start_date', '2026-01-01')
            ->set('end_date', '2026-02-01')
            ->call('generateReport');
        Livewire::test(HighStockReport::class);

        $this->assertEqualsCanonicalizing(
            ['profit-loss-report', 'high-stock-report'],
            $this->admin->notifications()->get()->pluck('data.name')->all()
        );
    }

    public function test_the_settings_and_notification_pages_render_and_opening_marks_read(): void
    {
        $this->actingAs($this->admin);
        Category::create(['category_code' => 'C4', 'category_name' => 'Dairy']);
        $notification = $this->admin->notifications()->sole();
        $title = AdminEventNotification::title($notification->data);

        $this->get(route('settings.notifications'))->assertOk()->assertSee($title);
        $this->get(route('notifications.index'))->assertOk()->assertSee($title);
        $this->get(route('notifications.open', $notification->id))->assertRedirect($notification->data['url']);

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_a_user_cannot_open_someone_elses_notification(): void
    {
        $this->actingAs($this->admin);
        Category::create(['category_code' => 'C5', 'category_name' => 'Fruit']);

        $this->actingAs($this->clerk)
            ->get(route('notifications.open', $this->admin->notifications()->sole()->id))
            ->assertNotFound();
    }

    public function test_all_clear_empties_the_header_dropdown(): void
    {
        $this->actingAs($this->admin);
        Category::create(['category_code' => 'C6', 'category_name' => 'Meat']);

        $this->get(route('notifications.index'))
            ->assertSee(__('app.all-clear'))
            ->assertDontSee(__('app.no-notifications'));

        $this->post(route('notifications.read-all'))->assertRedirect();

        $this->get(route('notifications.index'))
            ->assertDontSee(__('app.all-clear'))
            ->assertSee(__('app.no-notifications'));
    }
}
