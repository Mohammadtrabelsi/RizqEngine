@extends('layouts.app')

@section('title', __('activitylog.activity_log_details'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="flex justify-end print:hidden">
            <a href="{{ route('activity-logs.index') }}" class="btn btn-outline">
                <i class="bi bi-arrow-left"></i> {{ __('activitylog.back_to_activity_logs') }}
            </a>
        </div>

        <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
            <x-report.panel :title="__('activitylog.activity_details')">
                <dl class="m-0 space-y-2 px-5 py-4 text-sm">
                    <x-doc.row :label="__('activitylog.description')">{{ ucfirst($activity->description) }}</x-doc.row>
                    <x-doc.row :label="__('activitylog.event')">{{ ucfirst($activity->event ?? 'n/a') }}</x-doc.row>
                    <x-doc.row :label="__('activitylog.module')">{{ $activity->log_name ?? 'default' }}</x-doc.row>
                    <x-doc.row :label="__('activitylog.subject')">{{ $activity->subject_type ? \Illuminate\Support\Str::headline(class_basename($activity->subject_type)).' #'.$activity->subject_id : '—' }}</x-doc.row>
                    <x-doc.row :label="__('activitylog.performed_by')">{{ $activity->causer?->name ?? 'System' }}</x-doc.row>
                    <x-doc.row :label="__('activitylog.date_time')">{{ $activity->created_at->format('d M, Y H:i:s') }}</x-doc.row>
                </dl>
            </x-report.panel>

            <x-report.panel :title="__('activitylog.attribute_changes')">
                @if(count($changeSet['keys']))
                    <div class="overflow-x-auto max-md:p-3">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">{{ __('activitylog.old_value') }}</th>
                                    <th scope="col">{{ __('activitylog.new_value') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($changeSet['keys'] as $key)
                                    <tr>
                                        <td class="font-semibold">{{ \Illuminate\Support\Str::headline($key) }}</td>
                                        <td class="break-all text-danger" data-label="{{ __('activitylog.old_value') }}">{{ is_array($changeSet['old'][$key] ?? null) ? json_encode($changeSet['old'][$key]) : ($changeSet['old'][$key] ?? '—') }}</td>
                                        <td class="break-all text-ok" data-label="{{ __('activitylog.new_value') }}">{{ is_array($changeSet['new'][$key] ?? null) ? json_encode($changeSet['new'][$key]) : ($changeSet['new'][$key] ?? '—') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="m-0 px-5 py-4 text-sm text-body">{{ __('activitylog.no_attribute_changes') }}</p>
                @endif
            </x-report.panel>
        </div>
    </x-report.page>
@endsection
