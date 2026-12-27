<?php

namespace App\Livewire\Reports;

use App\Services\AdminNotifier;
use App\Services\Reports\BenefitService;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

/**
 * Benefit report: realised benefit of a period with its recap.
 */
class BenefitReport extends Component
{
    public $start_date;

    public $end_date;

    /** Period the figures are computed for; only changes on a valid submit. */
    public array $period = [];

    protected $rules = [
        'start_date' => 'required|date|before_or_equal:end_date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ];

    public function mount()
    {
        abort_if(Gate::denies('access_reports'), 403);

        $this->start_date = today()->startOfMonth()->format('Y-m-d');
        $this->end_date = today()->format('Y-m-d');
        $this->period = [$this->start_date, $this->end_date];
    }

    public function render(BenefitService $service)
    {
        return view('livewire.reports.benefit-report', [
            'recap' => $service->recap(...$this->period),
            'incompleteSales' => $service->incompleteSales(...$this->period)->orderByDesc('date')->limit(50)->get(),
        ]);
    }

    public function generateReport()
    {
        $this->validate();

        $this->period = [$this->start_date, $this->end_date];

        app(AdminNotifier::class)->reportGenerated('benefit-report');
    }
}
