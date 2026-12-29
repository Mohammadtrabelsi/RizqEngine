<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\Str;

/**
 * Builds the breadcrumb trail for the admin screens from the current route, so
 * every page gets one without declaring it in its own view.
 *
 * A new section only needs an entry in SECTIONS.
 */
class Breadcrumbs
{
    /** Route name prefix => [label translation key, index route]. */
    private const SECTIONS = [
        'products' => ['menu.products', 'products.index'],
        'product-categories' => ['product.categories', 'product-categories.index'],
        'barcode' => ['menu.print-barcode', 'barcode.print'],
        'customers' => ['nav.customers', 'customers.index'],
        'suppliers' => ['nav.suppliers', 'suppliers.index'],
        'currencies' => ['menu.currencies', 'currencies.index'],
        'settings' => ['nav.settings', 'settings.index'],
        'incomplete-records' => ['completeness.title', 'incomplete-records.index'],
        'notifications' => ['app.notifications', 'notifications.index'],
        'units' => ['menu.units', 'units.index'],
        'taxes' => ['menu.taxes', 'taxes.index'],
        'withholding-taxes' => ['menu.withholding_taxes', 'withholding-taxes.index'],
        'monthly-budgets' => ['finance.monthly_budgets', 'monthly-budgets.index'],
        'outings' => ['finance.outings', 'outings.index'],
        'invoice-archive' => ['finance.invoice_archive', 'invoice-archive.index'],
        'expenses' => ['menu.expenses', 'expenses.index'],
        'expense-categories' => ['expense-category.categories', 'expense-categories.index'],
        'adjustments' => ['menu.stock-adjustments', 'adjustments.index'],
        'stock-exits' => ['menu.stock-exits', 'stock-exits.index'],
        'stock-entries' => ['menu.stock-exits', 'stock-exits.index'],
        'drivers' => ['menu.drivers', 'drivers.index'],
        'vehicles' => ['menu.vehicles', 'vehicles.index'],
        'warehouses' => ['warehouses.warehouses', 'warehouses.index'],
        'stock-transfers' => ['warehouses.stock_transfers', 'stock-transfers.index'],
        'inventories' => ['inventories.inventories', 'inventories.index'],
        'batches' => ['batches.batches', 'batches.index'],
        'serial-numbers' => ['batches.serial_numbers', 'serial-numbers.index'],
        'cash-register' => ['cash_register.cash_register', 'cash-register.index'],
        'purchases' => ['menu.purchases', 'purchases.index'],
        'purchase-payments' => ['menu.purchases', 'purchases.index'],
        'purchase-returns' => ['menu.purchase-returns', 'purchase-returns.index'],
        'purchase-return-payments' => ['menu.purchase-returns', 'purchase-returns.index'],
        'app.pos' => ['nav.point_of_sale', 'app.pos.index'],
        'sales' => ['menu.sales', 'sales.index'],
        'old-payments' => ['old_payments.old_payments', 'old-payments.index'],
        'sale-payments' => ['menu.sales', 'sales.index'],
        'sale-returns' => ['menu.sale-returns', 'sale-returns.index'],
        'sale-return-payments' => ['menu.sale-returns', 'sale-returns.index'],
        'quotations' => ['menu.quotations', 'quotations.index'],
        'quotation-sales' => ['menu.quotations', 'quotations.index'],
        'bon-commandes' => ['boncommande.bon_commandes', 'bon-commandes.index'],
        'commandes' => ['menu.orders', 'commandes.index'],
        'bon-livraisons' => ['bonlivraison.bon_livraisons', 'bon-livraisons.index'],
        'profile' => ['app.profile', 'profile.edit'],
        'users' => ['menu.user-management', 'users.index'],
        'roles' => ['menu.roles-permissions', 'roles.index'],
        'system-status' => ['system.menu', 'system-status.index'],
        'activity-logs' => ['menu.activity-logs', 'activity-logs.index'],
        'documentation' => ['menu.documentation', 'documentation.index'],
        'periodic-summary-report' => ['menu.periodic-summary-report', 'periodic-summary-report.index'],
        'benefit-report' => ['menu.benefit-report', 'benefit-report.index'],
        'profit-loss-report' => ['menu.profit-loss-report', 'profit-loss-report.index'],
        'payments-report' => ['menu.payments-report', 'payments-report.index'],
        'sales-report' => ['menu.sales-report', 'sales-report.index'],
        'purchases-report' => ['menu.purchases-report', 'purchases-report.index'],
        'sales-return-report' => ['menu.sales-return-report', 'sales-return-report.index'],
        'purchases-return-report' => ['menu.purchases-return-report', 'purchases-return-report.index'],
        'inventory-valuation-report' => ['menu.inventory-valuation-report', 'inventory-valuation-report.index'],
        'low-stock-report' => ['menu.low-stock-report', 'low-stock-report.index'],
        'high-stock-report' => ['menu.high-stock-report', 'high-stock-report.index'],
        'stock-movement-report' => ['menu.stock-movement-report', 'stock-movement-report.index'],
        'product-movement-report' => ['menu.product-movement-report', 'product-movement-report.index'],
        'vat-return-report' => ['menu.vat-return-report', 'vat-return-report.index'],
        'expense-by-vehicle-report' => ['menu.expense-by-vehicle-report', 'expense-by-vehicle-report.index'],
        'expense-by-driver-report' => ['menu.expense-by-driver-report', 'expense-by-driver-report.index'],
    ];

    /** Route name => label of the last crumb, where the action name is not enough. */
    private const PAGES = [
        'settings.general' => 'settings.general_settings',
        'settings.tax' => 'settings.tax_settings',
        'settings.pos' => 'settings.pos_settings',
        'settings.mail' => 'settings.mail_settings',
        'settings.notifications' => 'notifications.settings_title',
        'settings.images' => 'settings.default_product_image',
        'warehouses.stock' => 'warehouses.stock_state',
        'customers.prices' => 'customer.price_list',
        'quotation-sales.create' => 'sales.make_sale',
        'stock-entries.create' => 'stockexit.declare_return',
    ];

    private const ACTIONS = ['create', 'edit', 'import'];

    /** First of these filled attributes names a record. */
    private const RECORD_LABELS = [
        'reference', 'product_name', 'category_name', 'customer_name', 'supplier_name',
        'currency_name', 'batch_number', 'registration', 'name',
    ];

    /**
     * @return list<array{label: string, url: ?string}> Empty when the page has no
     *                                                  trail (dashboard, unknown route).
     */
    public static function forRoute(?Route $route): array
    {
        $name = (string) $route?->getName();
        $prefix = Str::beforeLast($name, '.');
        $action = Str::afterLast($name, '.');

        if (! isset(self::SECTIONS[$prefix])) {
            return [];
        }

        [$sectionLabel, $indexRoute] = self::SECTIONS[$prefix];

        $trail = [
            self::crumb(__('nav.dashboard'), route('dashboard')),
            self::crumb(__($sectionLabel), route($indexRoute)),
        ];

        if ($record = self::record($route, $prefix)) {
            $trail[] = $record;
        }

        if (str_ends_with($prefix, '-payments') && $prefix !== 'old-payments') {
            $parameters = $route->parameters();
            $trail[] = self::crumb(__('sales.payments'), route("$prefix.index", [reset($parameters)]));
        }

        if (isset(self::PAGES[$name])) {
            $trail[] = self::crumb(__(self::PAGES[$name]));
        } elseif (in_array($action, self::ACTIONS, true) && $name !== $indexRoute) {
            $trail[] = self::crumb(__("breadcrumbs.$action"));
        }

        // The last crumb is the current page, so it is never a link.
        $trail[array_key_last($trail)]['url'] = null;

        return $trail;
    }

    /**
     * The record the page is about: the first route parameter, which is either an
     * already bound model or an id / slug.
     *
     * @return array{label: string, url: ?string}|null
     */
    private static function record(Route $route, string $prefix): ?array
    {
        $parameters = $route->parameters();

        if ($parameters === []) {
            return null;
        }

        $key = array_key_first($parameters);
        $value = $parameters[$key];

        if ($key === 'section') {
            return self::crumb(__("documentation.sections.$value.title"));
        }

        if (! $value instanceof Model) {
            $class = 'App\\Models\\'.Str::studly(Str::beforeLast($key, '_id'));
            $value = class_exists($class) ? $class::find($value) : null;

            if (! $value) {
                return null;
            }
        }

        // e.g. purchase_return_id => purchase-returns.show
        $showRoute = Str::of($key)->beforeLast('_id')->snake()->replace('_', '-')->plural().'.show';

        return self::crumb(
            self::recordLabel($value),
            RouteFacade::has($showRoute) ? route($showRoute, $value) : null,
        );
    }

    private static function recordLabel(Model $record): string
    {
        if (method_exists($record, 'label')) {
            return $record->label();
        }

        foreach (self::RECORD_LABELS as $attribute) {
            // Read through the raw attributes first: not every model has each column.
            if (filled($record->getAttributes()[$attribute] ?? null)) {
                return (string) $record->getAttribute($attribute);
            }
        }

        return '#'.$record->getKey();
    }

    /** @return array{label: string, url: ?string} */
    private static function crumb(string $label, ?string $url = null): array
    {
        return ['label' => $label, 'url' => $url];
    }
}
