<div>
    {{-- Filters container --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="border-b border-hairline px-5 py-4 font-display font-bold text-ink rounded-t-card">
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
                <li class="list-group-item px-5 py-4" wire:key="activity-{{ $activity->id }}">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div class="min-w-0">
                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                <x-ui.tone-badge :tone="$this->eventTone($activity->event)">
                                    {{ \Illuminate\Support\Facades\Lang::has('activitylog.event_'.$activity->event) ? __('activitylog.event_'.$activity->event) : ($activity->event ?? 'n/a') }}
                                </x-ui.tone-badge>
                                <span class="fw-bold text-ink">{{ $activity->description }}</span>
                            </div>
                            <dl class="m-0 grid grid-cols-[auto_minmax(0,1fr)] items-baseline gap-x-4 gap-y-1.5 text-sm">
                                <dt class="font-normal text-muted">{{ __('activitylog.module') }}</dt>
                                <dd class="m-0 break-words text-ink">{{ $activity->log_name }}</dd>
                                <dt class="font-normal text-muted">{{ __('activitylog.subject') }}</dt>
                                <dd class="m-0 break-words text-ink">
                                    @if($activity->subject_type)
                                        {{ \Illuminate\Support\Str::headline(class_basename($activity->subject_type)) }} #{{ $activity->subject_id }}
                                    @else
                                        &mdash;
                                    @endif
                                </dd>
                                <dt class="font-normal text-muted">{{ __('activitylog.performed_by') }}</dt>
                                <dd class="m-0 break-words text-ink">{{ $activity->causer->name ?? 'System' }}</dd>
                                <dt class="font-normal text-muted">{{ __('activitylog.date_time') }}</dt>
                                <dd class="m-0 text-ink">{{ $activity->created_at->format('d M, Y H:i') }}</dd>
                            </dl>
                        </div>
                        <a href="{{ route('activity-logs.show', $activity->id) }}" class="btn btn-outline btn-sm shrink-0" title="{{ __('activitylog.activity_details') }}"><i class="bi bi-eye"></i></a>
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
