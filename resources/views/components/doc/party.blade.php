{{-- Contact panel for one side of a document (company, customer, supplier). --}}
@props(['title', 'name', 'address' => null, 'email' => null, 'phone' => null])

<x-report.panel :title="$title">
    <div class="space-y-1 px-5 py-4 text-sm text-body">
        <div class="font-semibold text-ink">{{ $name }}</div>
        <div>{{ $address }}</div>
        <div>{{ __('common.email') }}: {{ $email }}</div>
        <div>{{ __('common.phone') }}: {{ $phone }}</div>
    </div>
</x-report.panel>
