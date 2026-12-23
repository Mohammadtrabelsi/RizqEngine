<?php

namespace App\Livewire\Reports;

use App\Services\AdminNotifier;
use App\Services\Reports\HighStockService;
use Livewire\Component;
use Livewire\WithPagination;

class HighStockReport extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function mount(): void
    {
        app(AdminNotifier::class)->reportGenerated('high-stock-report');
    }

    public function render(HighStockService $service)
    {
        return view('livewire.reports.high-stock-report', [
            'products' => $service->paginate(15),
            'highStockCount' => $service->highStockCount(),
        ]);
    }
}
