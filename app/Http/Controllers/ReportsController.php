<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class ReportsController extends Controller
{
    public function profitLossReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.profit-loss.index');
    }

    public function periodicSummaryReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.periodic-summary.index');
    }

    public function benefitReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.benefit.index');
    }

    public function paymentsReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.payments.index');
    }

    public function salesReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.sales.index');
    }

    public function purchasesReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.purchases.index');
    }

    public function salesReturnReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.sales-return.index');
    }

    public function purchasesReturnReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.purchases-return.index');
    }

    public function inventoryValuationReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.inventory-valuation.index');
    }

    public function lowStockReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.low-stock.index');
    }

    public function highStockReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.high-stock.index');
    }

    public function stockMovementReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.stock-movement.index');
    }

    public function productMovementReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.product-movement.index');
    }

    public function vatReturnReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.vat-return.index');
    }

    public function expenseByVehicleReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.expense-by-vehicle.index');
    }

    public function expenseByDriverReport()
    {
        abort_if(Gate::denies('access_reports'), 403);

        return view('reports.expense-by-driver.index');
    }
}
