<?php

use App\Support\UiStatus;
use Illuminate\Support\Facades\Blade;

it('maps statuses to tones with a neutral fallback', function () {
    expect(UiStatus::tone('payment', 'paid'))->toBe('success')
        ->and(UiStatus::tone('payment', 'partial'))->toBe('warning')
        ->and(UiStatus::tone('payment', 'nope'))->toBe('neutral')
        ->and(UiStatus::tone('unknown', 'paid'))->toBe('neutral');
});

it('only uses known tones', function () {
    foreach (UiStatus::MAP as $statuses) {
        foreach ($statuses as $tone) {
            expect(UiStatus::TONES)->toContain($tone);
        }
    }
});

it('renders status-badge with dot, text and tone', function () {
    $html = Blade::render('<x-ui.status-badge domain="payment" value="paid" />');

    expect($html)->toContain('data-tone="success"')
        ->toContain('aria-hidden="true"')
        ->toContain(__('status.paid'));
});

it('renders card with title, footer and no physical direction classes', function () {
    $html = Blade::render('<x-ui.card title="Hello"><p>Body</p><x-slot:footer>Foot</x-slot:footer></x-ui.card>');

    expect($html)->toContain('Hello')->toContain('Body')->toContain('Foot')
        ->not->toMatch('/\b(ml|mr|pl|pr)-\d|text-(left|right)\b/');
});

it('renders filter-bar chips with accessible remove buttons', function () {
    $html = Blade::render('<x-ui.filter-bar search="q" :chips="[[\'label\' => \'Paid\', \'remove\' => \'clear(1)\']]" />');

    expect($html)->toContain('wire:model.live.debounce.300ms="q"')
        ->toContain('wire:click="clear(1)"')
        ->toContain('aria-label=');
});

it('renders form-section and timeline', function () {
    $form = Blade::render('<x-ui.form-section title="Details" description="Desc">Fields</x-ui.form-section>');
    $tl = Blade::render('<x-ui.timeline :items="[[\'title\' => \'A\', \'meta\' => \'m\', \'tone\' => \'success\'], [\'title\' => \'B\']]" />');

    expect($form)->toContain('Details')->toContain('Desc')->toContain('Fields')
        ->and($tl)->toContain('<ol')->toContain('bg-tone-success')->toContain('start-[5px]');
});

it('renders record-list as a grid with aria-sort and no table', function () {
    $html = Blade::render(<<<'BLADE'
<x-ui.record-list :columns="[['key' => 'name', 'label' => 'Name', 'sortable' => true], ['key' => 'total', 'label' => 'Total']]" sortBy="name" sortDir="desc" selectable>
    <x-ui.record-list.row :selected="true">Row</x-ui.record-list.row>
</x-ui.record-list>
BLADE);

    expect($html)->toContain('role="table"')
        ->toContain('aria-sort="descending"')
        ->toContain('bg-brand-soft')
        ->toContain('Row')
        ->not->toContain('<table');
});

it('mirrors pagination arrows in RTL', function () {
    $html = view('vendor.pagination.bootstrap-5', [
        'paginator' => new Illuminate\Pagination\LengthAwarePaginator([], 40, 10, 2, ['path' => '/x']),
        'elements' => [[1 => '/x?page=1', 2 => '/x?page=2']],
    ])->render();

    expect($html)->toContain('rtl:-scale-x-100')->not->toContain('indigo');
});
