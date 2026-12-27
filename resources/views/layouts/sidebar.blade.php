{{--
    RizqEngine — primary navigation as a vertical sidebar.
    Single-accent ink design, unified with the redesign dashboard shell:
    text items grouped under mono headings, an accent-filled active item, and a
    shift card pinned to the bottom. Sections with more than one destination are
    collapsible so every route/feature is reachable directly from the sidebar —
    mirroring the inline items previously only shown in menu-secondary. Toggling
    is handled by the vanilla `data-toggle="submenu"` handler in app.js.
--}}
<aside class="app-sidebar" id="app-sidebar">
    <div class="app-sidebar-brand">
        <a href="{{ route('dashboard') }}" class="app-sidebar-brand-link flex items-center gap-3">
            {{-- White-label client logo precedes the application logo. --}}
            @if($sidebarSettings->client_logo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($sidebarSettings->client_logo) }}" alt="{{ $sidebarSettings->client_name ?? 'Client logo' }}" class="app-sidebar-logo-img">
            @endif
            <x-logo-mark tone="dark" />
            <span class="app-sidebar-brand-name">{{ $sidebarSettings->client_name ?? 'RizqEngine' }}</span>
        </a>
        <button class="app-sidebar-close d-lg-none" type="button"
                data-toggle="collapse" data-target="#app-sidebar" aria-label="Close menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="app-sidebar-nav" aria-label="{{ __('menu.products') }}">
        <ul class="app-sidebar-list">
            {{-- OVERVIEW --}}
            <li class="app-sidebar-heading">{{ __('nav.group.overview') }}</li>
            <li class="app-sidebar-item {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'is-active' : '' }}">
                <a class="app-sidebar-link" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> <span>{{ __('nav.dashboard') }}</span>
                </a>
            </li>
            @can('create_pos_sales')
            <li class="app-sidebar-item {{ request()->routeIs('app.pos.*') ? 'is-active' : '' }}">
                <a class="app-sidebar-link" href="{{ route('app.pos.index') }}">
                    <i class="bi bi-shop"></i> <span>{{ __('nav.point_of_sale') }}</span>
                </a>
            </li>
            @endcan

            @can('access_cash_register')
            <li class="app-sidebar-item {{ request()->routeIs('cash-register.*') ? 'is-active' : '' }}">
                <a class="app-sidebar-link" href="{{ route('cash-register.index') }}">
                    <i class="bi bi-cash-stack"></i> <span>{{ __('cash_register.cash_register') }}</span>
                </a>
            </li>
            @endcan

            {{-- TRANSACTIONS --}}
            <li class="app-sidebar-heading">{{ __('nav.group.transactions') }}</li>

            @can('access_products')
            <li class="app-sidebar-item {{ $inProducts ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inProducts ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inProducts ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-box-seam"></i> <span>{{ __('nav.products') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inProducts ? 'is-open' : '' }}">
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('products.index') ? 'is-active' : '' }}" href="{{ route('products.index') }}">{{ __('menu.all-products') }}</a></li>
                    @can('create_products')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('products.create') ? 'is-active' : '' }}" href="{{ route('products.create') }}">{{ __('menu.create-product') }}</a></li>
                    @endcan
                    @can('access_product_categories')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('product-categories.*') ? 'is-active' : '' }}" href="{{ route('product-categories.index') }}">{{ __('menu.categories') }}</a></li>
                    @endcan
                    @can('print_barcodes')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('barcode.print') ? 'is-active' : '' }}" href="{{ route('barcode.print') }}">{{ __('menu.print-barcode') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcan

            @canany(['access_sales', 'access_sale_returns', 'access_old_payments'])
            <li class="app-sidebar-item {{ $inSales ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inSales ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inSales ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-graph-up-arrow"></i> <span>{{ __('nav.sales') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inSales ? 'is-open' : '' }}">
                    @can('access_sales')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('sales.*') || request()->routeIs('sale-payments*') ? 'is-active' : '' }}" href="{{ route('sales.index') }}">{{ __('menu.all-sales') }}</a></li>
                    @endcan
                    @can('access_old_payments')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('old-payments.*') ? 'is-active' : '' }}" href="{{ route('old-payments.index') }}">{{ __('old_payments.old_payments') }}</a></li>
                    @endcan
                    @can('access_sale_returns')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('sale-returns.*') || request()->routeIs('sale-return-payments*') ? 'is-active' : '' }}" href="{{ route('sale-returns.index') }}">{{ __('menu.all-sale-returns') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @canany(['access_purchases', 'access_purchase_returns'])
            <li class="app-sidebar-item {{ $inPurchases ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inPurchases ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inPurchases ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-bag-check"></i> <span>{{ __('nav.purchases') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inPurchases ? 'is-open' : '' }}">
                    @can('access_purchases')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('purchases.*') || request()->routeIs('purchase-payments*') ? 'is-active' : '' }}" href="{{ route('purchases.index') }}">{{ __('menu.all-purchases') }}</a></li>
                    @endcan
                    @can('access_purchase_returns')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('purchase-returns.*') || request()->routeIs('purchase-return-payments*') ? 'is-active' : '' }}" href="{{ route('purchase-returns.index') }}">{{ __('menu.all-purchase-returns') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @canany(['access_adjustments', 'access_stock_exits', 'create_stock_exits'])
            <li class="app-sidebar-item {{ $inStock ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inStock ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inStock ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-boxes"></i> <span>{{ __('nav.stock') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inStock ? 'is-open' : '' }}">
                    @can('access_stock_exits')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('stock-exits.*') || request()->routeIs('stock-entries.*') ? 'is-active' : '' }}" href="{{ route('stock-exits.index') }}">{{ __('menu.all-stock-exits') }}</a></li>
                    @endcan
                    @can('access_adjustments')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('adjustments.*') ? 'is-active' : '' }}" href="{{ route('adjustments.index') }}">{{ __('menu.all-adjustments') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @canany(['access_bon_commandes', 'access_quotations', 'access_commandes', 'access_bon_livraisons'])
            <li class="app-sidebar-item {{ $inOrders ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inOrders ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inOrders ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-clipboard-check"></i> <span>{{ __('nav.orders') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inOrders ? 'is-open' : '' }}">
                    @can('access_bon_commandes')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('bon-commandes.*') ? 'is-active' : '' }}" href="{{ route('bon-commandes.index') }}">{{ __('menu.all-bon-commandes') }}</a></li>
                    @endcan
                    @can('access_quotations')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('quotations.index') ? 'is-active' : '' }}" href="{{ route('quotations.index') }}">{{ __('menu.all-quotations') }}</a></li>
                    @can('create_adjustments')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('quotations.create') ? 'is-active' : '' }}" href="{{ route('quotations.create') }}">{{ __('menu.create-quotation') }}</a></li>
                    @endcan
                    @endcan
                    @can('access_commandes')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('commandes.*') ? 'is-active' : '' }}" href="{{ route('commandes.index') }}">{{ __('menu.all-commandes') }}</a></li>
                    @endcan
                    @can('access_bon_livraisons')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('bon-livraisons.*') ? 'is-active' : '' }}" href="{{ route('bon-livraisons.index') }}">{{ __('menu.all-bon-livraisons') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @can('access_expenses')
            <li class="app-sidebar-item {{ $inExpenses ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inExpenses ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inExpenses ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-wallet2"></i> <span>{{ __('nav.expenses') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inExpenses ? 'is-open' : '' }}">
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('expenses.index') ? 'is-active' : '' }}" href="{{ route('expenses.index') }}">{{ __('menu.all-expenses') }}</a></li>
                    @can('create_expenses')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('expenses.create') ? 'is-active' : '' }}" href="{{ route('expenses.create') }}">{{ __('menu.create-expense') }}</a></li>
                    @endcan
                    @can('access_expense_categories')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('expense-categories.*') ? 'is-active' : '' }}" href="{{ route('expense-categories.index') }}">{{ __('menu.categories') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcan

            {{-- FINANCE --}}
            @php($inFinance = request()->routeIs('monthly-budgets.*') || request()->routeIs('outings.*') || request()->routeIs('invoice-archive.*'))
            <li class="app-sidebar-heading">{{ __('finance.monthly_budgets') }}</li>
            <li class="app-sidebar-item {{ $inFinance ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inFinance ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inFinance ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-piggy-bank"></i> <span>{{ __('finance.monthly_budgets') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inFinance ? 'is-open' : '' }}">
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('monthly-budgets.*') ? 'is-active' : '' }}" href="{{ route('monthly-budgets.index') }}">{{ __('finance.monthly_budgets') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('outings.*') ? 'is-active' : '' }}" href="{{ route('outings.index') }}">{{ __('finance.outings') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('invoice-archive.*') ? 'is-active' : '' }}" href="{{ route('invoice-archive.index') }}">{{ __('finance.invoice_archive') }}</a></li>
                </ul>
            </li>

            {{-- PEOPLE --}}
            @canany(['access_customers', 'access_suppliers', 'access_user_management'])
            <li class="app-sidebar-heading">{{ __('nav.group.people') }}</li>
            @endcanany
            @can('access_customers')
            <li class="app-sidebar-item {{ request()->routeIs('customers.*') ? 'is-active' : '' }}">
                <a class="app-sidebar-link" href="{{ route('customers.index') }}">
                    <i class="bi bi-people"></i> <span>{{ __('nav.customers') }}</span>
                </a>
            </li>
            @endcan

            @can('access_suppliers')
            <li class="app-sidebar-item {{ request()->routeIs('suppliers.*') ? 'is-active' : '' }}">
                <a class="app-sidebar-link" href="{{ route('suppliers.index') }}">
                    <i class="bi bi-truck"></i> <span>{{ __('nav.suppliers') }}</span>
                </a>
            </li>
            @endcan

            @can('access_user_management')
            <li class="app-sidebar-item {{ $inUsers ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inUsers ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inUsers ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-person-badge"></i> <span>{{ __('nav.staff_roles') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inUsers ? 'is-open' : '' }}">
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('users.index') ? 'is-active' : '' }}" href="{{ route('users.index') }}">{{ __('menu.all-users') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('users.create') ? 'is-active' : '' }}" href="{{ route('users.create') }}">{{ __('menu.create-user') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('roles*') ? 'is-active' : '' }}" href="{{ route('roles.index') }}">{{ __('menu.roles-permissions') }}</a></li>
                </ul>
            </li>
            @endcan

            {{-- DATA IMPORT --}}
            @canany(['create_products', 'create_customers', 'create_suppliers'])
            <li class="app-sidebar-heading">{{ __('nav.group.imports') }}</li>
            <li class="app-sidebar-item {{ $inImports ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inImports ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inImports ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-cloud-upload"></i> <span>{{ __('nav.imports') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inImports ? 'is-open' : '' }}">
                    @can('create_products')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('products.import') ? 'is-active' : '' }}" href="{{ route('products.import') }}">{{ __('nav.import_products') }}</a></li>
                    @endcan
                    @can('create_customers')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('customers.import') ? 'is-active' : '' }}" href="{{ route('customers.import') }}">{{ __('nav.import_customers') }}</a></li>
                    @endcan
                    @can('create_suppliers')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('suppliers.import') ? 'is-active' : '' }}" href="{{ route('suppliers.import') }}">{{ __('nav.import_suppliers') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- FLEET --}}
            @canany(['access_drivers', 'access_vehicles'])
            <li class="app-sidebar-heading">{{ __('nav.group.fleet') }}</li>
            <li class="app-sidebar-item {{ $inFleet ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inFleet ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inFleet ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-truck-front"></i> <span>{{ __('nav.fleet') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inFleet ? 'is-open' : '' }}">
                    @can('access_drivers')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('drivers*') ? 'is-active' : '' }}" href="{{ route('drivers.index') }}">{{ __('menu.drivers') }}</a></li>
                    @endcan
                    @can('access_vehicles')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('vehicles*') ? 'is-active' : '' }}" href="{{ route('vehicles.index') }}">{{ __('menu.vehicles') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @canany(['access_warehouses', 'access_stock_transfers', 'access_inventories', 'access_batches', 'access_serial_numbers'])
            @php($inWarehousing = request()->routeIs('warehouses*') || request()->routeIs('stock-transfers*') || request()->routeIs('inventories*') || request()->routeIs('batches*') || request()->routeIs('serial-numbers*'))
            <li class="app-sidebar-heading">{{ __('warehouses.warehouses') }}</li>
            <li class="app-sidebar-item {{ $inWarehousing ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inWarehousing ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inWarehousing ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-building"></i> <span>{{ __('warehouses.warehouses') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inWarehousing ? 'is-open' : '' }}">
                    @can('access_warehouses')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('warehouses.index') || request()->routeIs('warehouses.create') || request()->routeIs('warehouses.edit') ? 'is-active' : '' }}" href="{{ route('warehouses.index') }}">{{ __('warehouses.warehouses') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('warehouses.stock') ? 'is-active' : '' }}" href="{{ route('warehouses.stock') }}">{{ __('warehouses.stock_state') }}</a></li>
                    @endcan
                    @can('access_stock_transfers')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('stock-transfers*') ? 'is-active' : '' }}" href="{{ route('stock-transfers.index') }}">{{ __('warehouses.stock_transfers') }}</a></li>
                    @endcan
                    @can('access_inventories')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('inventories*') ? 'is-active' : '' }}" href="{{ route('inventories.index') }}">{{ __('inventories.inventories') }}</a></li>
                    @endcan
                    @can('access_batches')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('batches*') ? 'is-active' : '' }}" href="{{ route('batches.index') }}">{{ __('batches.batches') }}</a></li>
                    @endcan
                    @can('access_serial_numbers')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('serial-numbers*') ? 'is-active' : '' }}" href="{{ route('serial-numbers.index') }}">{{ __('batches.serial_numbers') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany

            {{-- INSIGHT --}}
            @canany(['access_reports', 'access_activity_logs', 'access_currencies', 'access_settings', 'access_units', 'access_taxes', 'access_system_monitoring'])
            <li class="app-sidebar-heading">{{ __('nav.group.insight') }}</li>
            @endcanany
            @can('access_reports')
            <li class="app-sidebar-item {{ $inReports ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inReports ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inReports ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-bar-chart-line"></i> <span>{{ __('nav.reports') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inReports ? 'is-open' : '' }}">
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('periodic-summary-report.index') ? 'is-active' : '' }}" href="{{ route('periodic-summary-report.index') }}">{{ __('menu.periodic-summary-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('benefit-report.index') ? 'is-active' : '' }}" href="{{ route('benefit-report.index') }}">{{ __('menu.benefit-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('profit-loss-report.index') ? 'is-active' : '' }}" href="{{ route('profit-loss-report.index') }}">{{ __('menu.profit-loss-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('payments-report.index') ? 'is-active' : '' }}" href="{{ route('payments-report.index') }}">{{ __('menu.payments-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('sales-report.index') ? 'is-active' : '' }}" href="{{ route('sales-report.index') }}">{{ __('menu.sales-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('purchases-report.index') ? 'is-active' : '' }}" href="{{ route('purchases-report.index') }}">{{ __('menu.purchases-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('sales-return-report.index') ? 'is-active' : '' }}" href="{{ route('sales-return-report.index') }}">{{ __('menu.sales-return-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('purchases-return-report.index') ? 'is-active' : '' }}" href="{{ route('purchases-return-report.index') }}">{{ __('menu.purchases-return-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('inventory-valuation-report.index') ? 'is-active' : '' }}" href="{{ route('inventory-valuation-report.index') }}">{{ __('menu.inventory-valuation-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('low-stock-report.index') ? 'is-active' : '' }}" href="{{ route('low-stock-report.index') }}">{{ __('menu.low-stock-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('high-stock-report.index') ? 'is-active' : '' }}" href="{{ route('high-stock-report.index') }}">{{ __('menu.high-stock-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('stock-movement-report.index') ? 'is-active' : '' }}" href="{{ route('stock-movement-report.index') }}">{{ __('menu.stock-movement-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('product-movement-report.index') ? 'is-active' : '' }}" href="{{ route('product-movement-report.index') }}">{{ __('menu.product-movement-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('vat-return-report.index') ? 'is-active' : '' }}" href="{{ route('vat-return-report.index') }}">{{ __('menu.vat-return-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('expense-by-vehicle-report.index') ? 'is-active' : '' }}" href="{{ route('expense-by-vehicle-report.index') }}">{{ __('menu.expense-by-vehicle-report') }}</a></li>
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('expense-by-driver-report.index') ? 'is-active' : '' }}" href="{{ route('expense-by-driver-report.index') }}">{{ __('menu.expense-by-driver-report') }}</a></li>
                </ul>
            </li>
            @endcan

            @canany(['access_currencies', 'access_settings', 'access_units', 'access_taxes', 'access_withholding_taxes'])
            <li class="app-sidebar-item {{ $inSettings ? 'is-active' : '' }}">
                <button type="button" class="app-sidebar-link app-sidebar-toggle {{ $inSettings ? 'is-open' : '' }}" data-toggle="submenu" aria-expanded="{{ $inSettings ? 'true' : 'false' }}">
                    <span class="app-sidebar-link-group"><i class="bi bi-gear"></i> <span>{{ __('nav.settings') }}</span></span>
                    <i class="bi bi-chevron-down app-sidebar-caret"></i>
                </button>
                <ul class="app-sidebar-sublist {{ $inSettings ? 'is-open' : '' }}">
                    @can('access_settings')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('settings*') ? 'is-active' : '' }}" href="{{ route('settings.index') }}">{{ __('menu.system-settings') }}</a></li>
                    @endcan
                    @can('access_units')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('units*') ? 'is-active' : '' }}" href="{{ route('units.index') }}">{{ __('menu.units') }}</a></li>
                    @endcan
                    @can('access_taxes')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('taxes*') ? 'is-active' : '' }}" href="{{ route('taxes.index') }}">{{ __('menu.taxes') }}</a></li>
                    @endcan
                    @can('access_withholding_taxes')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('withholding-taxes*') ? 'is-active' : '' }}" href="{{ route('withholding-taxes.index') }}">{{ __('menu.withholding_taxes') }}</a></li>
                    @endcan
                    @can('access_currencies')
                    <li><a class="app-sidebar-sublink {{ request()->routeIs('currencies*') ? 'is-active' : '' }}" href="{{ route('currencies.index') }}">{{ __('menu.currencies') }}</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @can('access_activity_logs')
            <li class="app-sidebar-item {{ request()->routeIs('activity-logs.*') ? 'is-active' : '' }}">
                <a class="app-sidebar-link" href="{{ route('activity-logs.index') }}">
                    <i class="bi bi-clock-history"></i> <span>{{ __('menu.activity-logs') }}</span>
                </a>
            </li>
            @endcan

            @can('access_system_monitoring')
            <li class="app-sidebar-item {{ request()->routeIs('system-status.*') ? 'is-active' : '' }}">
                <a class="app-sidebar-link" href="{{ route('system-status.index') }}">
                    <i class="bi bi-heart-pulse"></i> <span>{{ __('system.menu') }}</span>
                </a>
            </li>
            @endcan

            <li class="app-sidebar-item {{ request()->routeIs('documentation.*') ? 'is-active' : '' }}">
                <a class="app-sidebar-link" href="{{ route('documentation.index') }}">
                    <i class="bi bi-journal-text"></i> <span>{{ __('menu.documentation') }}</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="app-sidebar-shift">
        <p class="app-sidebar-shift-label">{{ __('dash.shift_open') }}</p>
        <p class="app-sidebar-shift-time">08:12 — {{ __('dash.now') }}</p>
        <p class="app-sidebar-shift-meta">{{ __('dash.register_role', ['register' => '01', 'role' => auth()->user()->role_label]) }}</p>
    </div>
</aside>
<div class="app-sidebar-backdrop d-lg-none" data-toggle="collapse" data-target="#app-sidebar"></div>
