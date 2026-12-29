<?php

namespace Tests\Feature\Components;

use App\Support\UiStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UiComponentsTest extends TestCase
{
    #[Test]
    public function it_maps_statuses_to_tones_with_a_neutral_fallback(): void
    {
        $this->assertSame('success', UiStatus::tone('payment', 'paid'));
        $this->assertSame('warning', UiStatus::tone('payment', 'partial'));
        $this->assertSame('neutral', UiStatus::tone('payment', 'nope'));
        $this->assertSame('neutral', UiStatus::tone('unknown', 'paid'));
    }

    #[Test]
    public function it_only_uses_known_tones(): void
    {
        foreach (UiStatus::MAP as $statuses) {
            foreach ($statuses as $tone) {
                $this->assertContains($tone, UiStatus::TONES);
            }
        }
    }

    #[Test]
    public function it_renders_status_badge_with_dot_text_and_tone(): void
    {
        $html = Blade::render('<x-ui.status-badge domain="payment" value="paid" />');

        $this->assertStringContainsString('data-tone="success"', $html);
        $this->assertStringContainsString('aria-hidden="true"', $html);
        $this->assertStringContainsString(__('status.paid'), $html);
    }

    #[Test]
    public function it_renders_card_with_title_footer_and_no_physical_direction_classes(): void
    {
        $html = Blade::render('<x-ui.card title="Hello"><p>Body</p><x-slot:footer>Foot</x-slot:footer></x-ui.card>');

        $this->assertStringContainsString('Hello', $html);
        $this->assertStringContainsString('Body', $html);
        $this->assertStringContainsString('Foot', $html);
        $this->assertDoesNotMatchRegularExpression('/\b(ml|mr|pl|pr)-\d|text-(left|right)\b/', $html);
    }

    #[Test]
    public function it_renders_filter_bar_chips_with_accessible_remove_buttons(): void
    {
        $html = Blade::render('<x-ui.filter-bar search="q" :chips="[[\'label\' => \'Paid\', \'remove\' => \'clear(1)\']]" />');

        $this->assertStringContainsString('wire:model.live.debounce.300ms="q"', $html);
        $this->assertStringContainsString('wire:click="clear(1)"', $html);
        $this->assertStringContainsString('aria-label=', $html);
    }

    #[Test]
    public function it_renders_form_section_and_timeline(): void
    {
        $form = Blade::render('<x-ui.form-section title="Details" description="Desc">Fields</x-ui.form-section>');
        $timeline = Blade::render('<x-ui.timeline :items="[[\'title\' => \'A\', \'meta\' => \'m\', \'tone\' => \'success\'], [\'title\' => \'B\']]" />');

        $this->assertStringContainsString('Details', $form);
        $this->assertStringContainsString('Desc', $form);
        $this->assertStringContainsString('Fields', $form);
        $this->assertStringContainsString('<ol', $timeline);
        $this->assertStringContainsString('bg-tone-success', $timeline);
        $this->assertStringContainsString('start-[5px]', $timeline);
    }

    #[Test]
    public function it_renders_record_list_as_a_grid_with_aria_sort_and_no_table(): void
    {
        $html = Blade::render(<<<'BLADE'
<x-ui.record-list :columns="[['key' => 'name', 'label' => 'Name', 'sortable' => true], ['key' => 'total', 'label' => 'Total']]" sortBy="name" sortDir="desc" selectable>
    <x-ui.record-list.row :selected="true">Row</x-ui.record-list.row>
</x-ui.record-list>
BLADE);

        $this->assertStringContainsString('role="table"', $html);
        $this->assertStringContainsString('aria-sort="descending"', $html);
        $this->assertStringContainsString('bg-brand-soft', $html);
        $this->assertStringContainsString('Row', $html);
        $this->assertStringNotContainsString('<table', $html);
    }

    #[Test]
    public function it_mirrors_pagination_arrows_in_rtl(): void
    {
        $html = view('vendor.pagination.bootstrap-5', [
            'paginator' => new LengthAwarePaginator([], 40, 10, 2, ['path' => '/x']),
            'elements' => [[1 => '/x?page=1', 2 => '/x?page=2']],
        ])->render();

        // The stylesheet flips .page-link icons under [dir="rtl"].
        $this->assertStringContainsString('bi-chevron-left', $html);
        $this->assertStringContainsString('[dir="rtl"] .page-link .bi { transform: scaleX(-1); }', (string) file_get_contents(resource_path('css/app.css')));
        $this->assertStringNotContainsString('indigo', $html);
    }
}
