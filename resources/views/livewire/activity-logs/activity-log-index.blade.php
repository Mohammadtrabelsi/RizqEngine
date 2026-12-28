<div>
    {{-- Filters container --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
            <h5 class="mb-0"><i class="bi bi-funnel text-primary"></i> {{ __('app.filters') }}</h5>
        </div>
        <div class="flex-auto p-2">
            <div class="row align-items-end">
                <div class="col-12 mb-3">
                    <label class="form-label small text-muted mb-1">{{ __('app.search') }}</label>
                    <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('app.search') }}">
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <label class="form-label small text-muted mb-1">{{ __('activitylog.event') }}</label>
                    <select wire:model.live="event" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        <option value="created">{{ __('activitylog.event_created') }}</option>
                        <option value="updated">{{ __('activitylog.event_updated') }}</option>
                        <option value="deleted">{{ __('activitylog.event_deleted') }}</option>
                        <option value="restored">{{ __('activitylog.event_restored') }}</option>
                    </select>
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <button type="button" wire:click="resetFilters" class="btn btn-secondary w-100">
                        <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
                    </button>
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <label class="form-label small text-muted mb-1">{{ __('reports.start_date') }}</label>
                    <input type="date" wire:model.live="dateFrom" class="form-control">
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <label class="form-label small text-muted mb-1">{{ __('reports.end_date') }}</label>
                    <input type="date" wire:model.live="dateTo" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mb-3">{{ $activities->links('pagination::bootstrap-5') }}</div>
    <div class="card border-0 shadow-sm mb-4">
        <x-ui.view-toggle />
        <ul class="data-grid list-group list-group-flush">
            @forelse($activities as $activity)
                <li class="list-group-item py-3" wire:key="activity-{{ $activity->id }}">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="mb-1">
                                <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline {{ $this->eventBadge($activity->event) }}">{{ $activity->event ?? 'n/a' }}</span>
                                <span class="fw-bold">{{ $activity->description }}</span>
                            </div>
                            <div><span class="text-muted">{{ __('activitylog.module') }}:</span> {{ $activity->log_name }}</div>
                            <div>
                                <span class="text-muted">{{ __('activitylog.subject') }}:</span>
                                @if($activity->subject_type)
                                    {{ \Illuminate\Support\Str::headline(class_basename($activity->subject_type)) }} #{{ $activity->subject_id }}
                                @else
                                    &mdash;
                                @endif
                            </div>
                            <div><span class="text-muted">{{ __('activitylog.performed_by') }}:</span> {{ $activity->causer->name ?? 'System' }}</div>
                            <div><span class="text-muted">{{ __('activitylog.date_time') }}:</span> {{ $activity->created_at->format('d M, Y H:i') }}</div>
                        </div>
                        <a href="{{ route('activity-logs.show', $activity->id) }}" class="btn btn-outline btn-sm" title="{{ __('activitylog.activity_details') }}"><i class="bi bi-eye"></i></a>
                    </div>
                </li>
            @empty
                <li class="list-group-item text-center text-muted">{{ __('activitylog.no_activity_logs') }}</li>
            @endforelse
        </ul>
    </div>

    <div class="d-flex justify-content-center">
        {{ $activities->links('pagination::bootstrap-5') }}
    </div>
</div>
