{{--
    Summary KPI cards for a report.

    Expects:
      $summary   array{count:int, total_amount:float, paid_amount:float, due_amount:float}
      $countLabel string  Label for the record count card (e.g. "Sales").
--}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-kpi-card :label="$countLabel" :value="number_format($summary['count'])" />
    <x-kpi-card :label="__('report.total')" :value="format_currency($summary['total_amount'])" />
    <x-kpi-card :label="__('report.paid')" :value="format_currency($summary['paid_amount'])" />
    <x-kpi-card :label="__('report.due')" :value="format_currency($summary['due_amount'])" :tone="$summary['due_amount'] > 0 ? 'warn' : 'default'" />
</div>
