{{-- List / card switch for the list below it. Handled in resources/js/app.js. --}}
<div class="view-toggle" role="group" aria-label="{{ __('app.view_mode') }}" wire:ignore>
    <button type="button" data-view-set="list" aria-pressed="false">
        <i class="bi bi-list-ul" aria-hidden="true"></i> {{ __('app.view_list') }}
    </button>
    <button type="button" data-view-set="card" aria-pressed="false">
        <i class="bi bi-grid" aria-hidden="true"></i> {{ __('app.view_card') }}
    </button>
</div>
