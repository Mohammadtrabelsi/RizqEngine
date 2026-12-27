<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\Request;
use Illuminate\View\View;

/**
 * Supplies the primary/secondary navigation their "active section" flags and
 * the store settings, so the sidebar and secondary-menu Blade views carry no
 *
 * @php routing logic.
 */
class NavigationComposer
{
    public function compose(View $view): void
    {
        $flags = [
            'inProducts' => Request::routeIs('products.*') || Request::routeIs('product-categories.*') || Request::routeIs('barcode.print'),
            'inSales' => Request::routeIs('sales.*') || Request::routeIs('sale-payments*') || Request::routeIs('sale-returns.*') || Request::routeIs('sale-return-payments.*') || Request::routeIs('old-payments.*'),
            'inPurchases' => Request::routeIs('purchases.*') || Request::routeIs('purchase-payments*') || Request::routeIs('purchase-returns.*') || Request::routeIs('purchase-return-payments.*'),
            'inStock' => Request::routeIs('adjustments.*') || Request::routeIs('stock-exits.*') || Request::routeIs('stock-entries.*'),
            'inQuotations' => Request::routeIs('quotations.*'),
            'inOrders' => Request::routeIs('bon-commandes.*') || Request::routeIs('quotations.*') || Request::routeIs('commandes.*') || Request::routeIs('bon-livraisons.*'),
            'inExpenses' => Request::routeIs('expenses.*') || Request::routeIs('expense-categories.*'),
            'inParties' => Request::routeIs('customers.*') || Request::routeIs('suppliers.*'),
            'inImports' => Request::routeIs('products.import') || Request::routeIs('customers.import') || Request::routeIs('suppliers.import'),
            'inReports' => Request::routeIs('*-report.index'),
            'inUsers' => Request::routeIs('users*') || Request::routeIs('roles*'),
            'inFleet' => Request::routeIs('drivers*') || Request::routeIs('vehicles*'),
            'inSettings' => Request::routeIs('currencies*') || Request::routeIs('units*') || Request::routeIs('settings*') || Request::routeIs('taxes*') || Request::routeIs('withholding-taxes*'),
        ];

        $flags['hasSecondary'] = in_array(true, $flags, true);
        $flags['sidebarSettings'] = settings();

        $view->with($flags);
    }
}
