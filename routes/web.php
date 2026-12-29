<?php

use App\Http\Controllers\BackupDownloadController;
use App\Http\Middleware\SetLocale;
use App\Livewire\Auth\Login as RedesignLogin;
use App\Livewire\Batches\BatchForm;
use App\Livewire\Batches\BatchIndex;
use App\Livewire\CashRegister\CashRegisterIndex;
use App\Livewire\Categories\CategoryImport;
use App\Livewire\Currencies\CurrencyForm;
use App\Livewire\Currencies\CurrencyIndex;
use App\Livewire\Customers\CustomerForm;
use App\Livewire\Customers\CustomerImport;
use App\Livewire\Customers\CustomerIndex;
use App\Livewire\Customers\CustomerPriceList;
use App\Livewire\Customers\CustomerShow;
use App\Livewire\Dashboard as RedesignDashboard;
use App\Livewire\Drivers\DriverForm;
use App\Livewire\Drivers\DriverImport;
use App\Livewire\Drivers\DriverIndex;
use App\Livewire\ExpenseCategories\ExpenseCategoryForm;
use App\Livewire\ExpenseCategories\ExpenseCategoryIndex;
use App\Livewire\Finance\InvoiceArchive;
use App\Livewire\Finance\MonthlyBudgetForm;
use App\Livewire\Finance\MonthlyBudgetIndex;
use App\Livewire\Finance\MonthlyBudgetShow;
use App\Livewire\Finance\OutingForm;
use App\Livewire\Finance\OutingIndex;
use App\Livewire\IncompleteRecords\IncompleteRecordIndex;
use App\Livewire\Inventories\InventoryForm;
use App\Livewire\Inventories\InventoryIndex;
use App\Livewire\Inventories\InventoryShow;
use App\Livewire\LandingPage as RedesignLandingPage;
use App\Livewire\OldPayments\OldPaymentForm;
use App\Livewire\OldPayments\OldPaymentIndex;
use App\Livewire\OldPayments\OldPaymentShow;
use App\Livewire\ProductCategories\CategoryForm;
use App\Livewire\ProductCategories\CategoryIndex;
use App\Livewire\Products\ProductImport;
use App\Livewire\SerialNumbers\SerialNumberIndex;
use App\Livewire\StockTransfers\StockTransferForm;
use App\Livewire\StockTransfers\StockTransferIndex;
use App\Livewire\Suppliers\SupplierForm;
use App\Livewire\Suppliers\SupplierImport;
use App\Livewire\Suppliers\SupplierIndex;
use App\Livewire\Suppliers\SupplierShow;
use App\Livewire\System\SystemStatus;
use App\Livewire\Taxes\TaxForm;
use App\Livewire\Taxes\TaxIndex;
use App\Livewire\Units\UnitForm;
use App\Livewire\Units\UnitIndex;
use App\Livewire\Vehicles\VehicleForm;
use App\Livewire\Vehicles\VehicleImport;
use App\Livewire\Vehicles\VehicleIndex;
use App\Livewire\Warehouses\WarehouseForm;
use App\Livewire\Warehouses\WarehouseIndex;
use App\Livewire\Warehouses\WarehouseStockDashboard;
use App\Livewire\WithholdingTaxes\WithholdingTaxForm;
use App\Livewire\WithholdingTaxes\WithholdingTaxIndex;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public front page — the RizqEngine landing screen.
// Namespace reset (\\) so the class-string action is not prefixed with the
// controller namespace configured in RouteServiceProvider.
Route::group(['namespace' => '\\'], function () {
    Route::get('/', RedesignLandingPage::class)->name('welcome');
});

// Public health probe for uptime monitors: {"healthy": bool}, 200 / 503,
// no details (see HealthController). Detailed status: /system-status.
Route::get('/health', 'HealthController')->middleware('throttle:60,1')->name('health');

Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, SetLocale::SUPPORTED_LOCALES, true)) {
        session()->put('locale', $locale);
    }

    return redirect()->back();
})->name('language.switch');

/*
|--------------------------------------------------------------------------
| Redesign screens (landing / sign-in / dashboard)
|--------------------------------------------------------------------------
| Modern redesign from the design handoff. Mounted on dedicated routes so the
| existing welcome / auth / home screens keep working unchanged.
*/
Route::group(['namespace' => '\\'], function () {
    Route::get('/landing', RedesignLandingPage::class)->name('redesign.landing');

    Route::middleware('guest')->group(function () {
        Route::get('/sign-in', RedesignLogin::class)->name('redesign.login');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', RedesignDashboard::class)->name('dashboard');
    });
});

Auth::routes(['register' => false]);

// Route the framework login screen to the RizqEngine sign-in. Registered
// after Auth::routes so it wins URI matching for GET /login; the POST /login
// handler and the other auth routes stay intact.
Route::redirect('/login', '/sign-in')->name('login.redirect');

Route::group(['middleware' => 'auth'], function () {
    Route::get('/home', 'HomeController@index')
        ->name('home');

    Route::get('/sales-purchases/chart-data', 'HomeController@salesPurchasesChart')
        ->name('sales-purchases.chart');

    Route::get('/current-month/chart-data', 'HomeController@currentMonthChart')
        ->name('current-month.chart');

    Route::get('/payment-flow/chart-data', 'HomeController@paymentChart')
        ->name('payment-flow.chart');

    Route::get('/documentation', 'DocumentationController@index')
        ->name('documentation.index');

    Route::get('/documentation/{section}', 'DocumentationController@show')
        ->name('documentation.show');
});

/*
|--------------------------------------------------------------------------
| Module Routes (migrated from nwidart modules)
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => 'auth'], function () {
    // Print Barcode
    Route::get('/products/print-barcode', 'BarcodeController@printBarcode')->name('barcode.print');
    // Product
    Route::group(['namespace' => '\\'], function () {
        Route::get('/products/import', ProductImport::class)->name('products.import');
        Route::get('/product-categories/import', CategoryImport::class)->name('product-categories.import');
        // Product Category (full-page Livewire components)
        Route::get('/product-categories', CategoryIndex::class)->name('product-categories.index');
        Route::get('/product-categories/create', CategoryForm::class)->name('product-categories.create');
        Route::get('/product-categories/{category}/edit', CategoryForm::class)->name('product-categories.edit');
    });
    Route::resource('products', 'ProductController');
});

// Parties — customers & suppliers management (full-page Livewire UI under the /parties prefix).
// Route names are kept unprefixed (customers.*, suppliers.*) for backward compatibility.
Route::group(['middleware' => 'auth', 'prefix' => 'parties', 'namespace' => '\\'], function () {
    // Customers (full-page Livewire components)
    Route::get('customers', CustomerIndex::class)->name('customers.index');
    Route::get('customers/import', CustomerImport::class)->name('customers.import');
    Route::get('customers/create', CustomerForm::class)->name('customers.create');
    Route::get('customers/{customer}', CustomerShow::class)->name('customers.show');
    Route::get('customers/{customer}/edit', CustomerForm::class)->name('customers.edit');
    Route::get('customers/{customer}/prices', CustomerPriceList::class)->name('customers.prices');

    // Suppliers (full-page Livewire components)
    Route::get('suppliers', SupplierIndex::class)->name('suppliers.index');
    Route::get('suppliers/import', SupplierImport::class)->name('suppliers.import');
    Route::get('suppliers/create', SupplierForm::class)->name('suppliers.create');
    Route::get('suppliers/{supplier}', SupplierShow::class)->name('suppliers.show');
    Route::get('suppliers/{supplier}/edit', SupplierForm::class)->name('suppliers.edit');
});

Route::group(['middleware' => 'auth'], function () {
    Route::group(['namespace' => '\\'], function () {
        // Currencies (full-page Livewire components)
        Route::get('/currencies', CurrencyIndex::class)->name('currencies.index');
        Route::get('/currencies/create', CurrencyForm::class)->name('currencies.create');
        Route::get('/currencies/{currency}/edit', CurrencyForm::class)->name('currencies.edit');
    });
});

Route::group(['middleware' => 'auth'], function () {
    // Settings landing (redirects to General)
    Route::get('/settings', 'SettingController@index')->name('settings.index');
    // General Settings
    Route::get('/settings/general', 'SettingController@general')->name('settings.general');
    Route::patch('/settings/general', 'SettingController@update')->name('settings.update');
    // Tax Settings
    Route::get('/settings/tax', 'SettingController@tax')->name('settings.tax');
    Route::patch('/settings/tax', 'SettingController@updateTax')->name('settings.tax.update');
    // Notification Settings
    Route::get('/settings/notifications', 'SettingController@notifications')->name('settings.notifications');
    Route::patch('/settings/notifications', 'SettingController@updateNotifications')->name('settings.notifications.update');
    // Products, suppliers and customers with missing information (admins only)
    Route::group(['namespace' => '\\'], function () {
        Route::get('/incomplete-records', IncompleteRecordIndex::class)->name('incomplete-records.index');
    });
    // The user's own notifications
    Route::get('/notifications', 'NotificationController@index')->name('notifications.index');
    Route::get('/notifications/{id}', 'NotificationController@open')->name('notifications.open');
    Route::post('/notifications/read-all', 'NotificationController@markAllRead')->name('notifications.read-all');
    // POS Settings
    Route::get('/settings/pos', 'SettingController@pos')->name('settings.pos');
    Route::patch('/settings/pos', 'SettingController@updatePos')->name('settings.pos.update');
    // Mail Settings
    Route::get('/settings/mail', 'SettingController@mail')->name('settings.mail');
    Route::patch('/settings/smtp', 'SettingController@updateSmtp')->name('settings.smtp.update');
    // Default Images
    Route::get('/settings/images', 'SettingController@images')->name('settings.images');
    Route::patch('/settings/images', 'SettingController@updateImages')->name('settings.images.update');
    Route::group(['namespace' => '\\'], function () {
        // Units (full-page Livewire components)
        Route::get('/units', UnitIndex::class)->name('units.index');
        Route::get('/units/create', UnitForm::class)->name('units.create');
        Route::get('/units/{unit}/edit', UnitForm::class)->name('units.edit');
        // Taxes (full-page Livewire components)
        Route::get('/taxes', TaxIndex::class)->name('taxes.index');
        Route::get('/taxes/create', TaxForm::class)->name('taxes.create');
        Route::get('/taxes/{tax}/edit', TaxForm::class)->name('taxes.edit');
        // Withholding taxes / retenues à la source (full-page Livewire components)
        Route::get('/withholding-taxes', WithholdingTaxIndex::class)->name('withholding-taxes.index');
        Route::get('/withholding-taxes/create', WithholdingTaxForm::class)->name('withholding-taxes.create');
        Route::get('/withholding-taxes/{withholding_tax}/edit', WithholdingTaxForm::class)->name('withholding-taxes.edit');
    });
});

Route::group(['middleware' => 'auth', 'namespace' => '\\'], function () {
    // Financial Assistant — monthly budgets, outings and invoice archive.
    Route::get('/monthly-budgets', MonthlyBudgetIndex::class)->name('monthly-budgets.index');
    Route::get('/monthly-budgets/create', MonthlyBudgetForm::class)->name('monthly-budgets.create');
    Route::get('/monthly-budgets/{monthlyBudget}', MonthlyBudgetShow::class)->name('monthly-budgets.show');
    Route::get('/monthly-budgets/{monthlyBudget}/edit', MonthlyBudgetForm::class)->name('monthly-budgets.edit');

    Route::get('/outings', OutingIndex::class)->name('outings.index');
    Route::get('/outings/create', OutingForm::class)->name('outings.create');
    Route::get('/outings/{outing}/edit', OutingForm::class)->name('outings.edit');

    Route::get('/invoice-archive', InvoiceArchive::class)->name('invoice-archive.index');
});

Route::group(['middleware' => 'auth'], function () {
    // Expense Category (full-page Livewire components)
    Route::group(['namespace' => '\\'], function () {
        Route::get('/expense-categories', ExpenseCategoryIndex::class)->name('expense-categories.index');
        Route::get('/expense-categories/create', ExpenseCategoryForm::class)->name('expense-categories.create');
        Route::get('/expense-categories/{expenseCategory}/edit', ExpenseCategoryForm::class)->name('expense-categories.edit');
    });
    // Expense
    Route::resource('expenses', 'ExpenseController')->except('show');
});

Route::group(['middleware' => 'auth'], function () {
    // Product Adjustment
    Route::resource('adjustments', 'AdjustmentController');
});

Route::group(['middleware' => 'auth'], function () {
    // Sortie-Retour: Bon de Sortie (BS)
    Route::resource('stock-exits', 'StockExitController')
        ->parameters(['stock-exits' => 'stockExit'])
        ->only(['index', 'create', 'store', 'show', 'destroy']);

    // Sortie-Retour: Bon d'Entrée (BE) — always tied to an origin BS
    Route::get('stock-exits/{stockExit}/return', 'StockEntryController@create')->name('stock-entries.create');
    Route::post('stock-exits/{stockExit}/return', 'StockEntryController@store')->name('stock-entries.store');
    Route::get('stock-entries/{stockEntry}', 'StockEntryController@show')->name('stock-entries.show');
});

Route::group(['middleware' => 'auth', 'namespace' => '\\'], function () {
    // Drivers (chauffeurs) — full-page Livewire components.
    Route::get('/drivers', DriverIndex::class)->name('drivers.index');
    Route::get('/drivers/import', DriverImport::class)->name('drivers.import');
    Route::get('/drivers/create', DriverForm::class)->name('drivers.create');
    Route::get('/drivers/{driver}/edit', DriverForm::class)->name('drivers.edit');

    // Vehicles (véhicules) — full-page Livewire components.
    Route::get('/vehicles', VehicleIndex::class)->name('vehicles.index');
    Route::get('/vehicles/import', VehicleImport::class)->name('vehicles.import');
    Route::get('/vehicles/create', VehicleForm::class)->name('vehicles.create');
    Route::get('/vehicles/{vehicle}/edit', VehicleForm::class)->name('vehicles.edit');

    // Warehouses (dépôts) — full-page Livewire components.
    Route::get('/warehouses', WarehouseIndex::class)->name('warehouses.index');
    Route::get('/warehouses/stock', WarehouseStockDashboard::class)->name('warehouses.stock');
    Route::get('/warehouses/create', WarehouseForm::class)->name('warehouses.create');
    Route::get('/warehouses/{warehouse}/edit', WarehouseForm::class)->name('warehouses.edit');

    // Stock transfers between warehouses.
    Route::get('/stock-transfers', StockTransferIndex::class)->name('stock-transfers.index');
    Route::get('/stock-transfers/create', StockTransferForm::class)->name('stock-transfers.create');

    // Inventories (physical stock counts).
    Route::get('/inventories', InventoryIndex::class)->name('inventories.index');
    Route::get('/inventories/create', InventoryForm::class)->name('inventories.create');
    Route::get('/inventories/{inventory}', InventoryShow::class)->name('inventories.show');

    // Old payments — one amount settles a client's oldest unpaid sales.
    Route::get('/old-payments', OldPaymentIndex::class)->name('old-payments.index');
    Route::get('/old-payments/create', OldPaymentForm::class)->name('old-payments.create');
    Route::get('/old-payments/{oldPayment}', OldPaymentShow::class)->name('old-payments.show');

    // Batches (lots) — traceability with DLC/DLUO.
    Route::get('/batches', BatchIndex::class)->name('batches.index');
    Route::get('/batches/create', BatchForm::class)->name('batches.create');
    Route::get('/batches/{batch}/edit', BatchForm::class)->name('batches.edit');

    // Serial numbers — individually tracked units.
    Route::get('/serial-numbers', SerialNumberIndex::class)->name('serial-numbers.index');

    // Cash register (caisse) — open/close sessions and daily Z report.
    Route::get('/cash-register', CashRegisterIndex::class)->name('cash-register.index');
});

Route::group(['middleware' => 'auth'], function () {
    // Generate PDF
    Route::get('/purchases/pdf/{id}', 'DocumentPdfController@purchase')->whereNumber('id')->name('purchases.pdf');
    // Withholding-tax certificate (certificat de retenue à la source).
    Route::get('/purchases/{id}/withholding-certificate', 'DocumentPdfController@withholdingCertificate')->whereNumber('id')
        ->name('purchases.withholding-certificate');
    // Sales
    Route::resource('purchases', 'PurchaseController');
    // Payments
    Route::group(['prefix' => 'purchase-payments', 'as' => 'purchase-payments.'], function () {
        Route::get('/{purchase_id}', 'PurchasePaymentsController@index')->name('index');
        Route::get('/{purchase_id}/create', 'PurchasePaymentsController@create')->name('create');
        Route::post('/store', 'PurchasePaymentsController@store')->name('store');
        Route::get('/{purchase_id}/edit/{purchasePayment}', 'PurchasePaymentsController@edit')->name('edit');
        Route::patch('/update/{purchasePayment}', 'PurchasePaymentsController@update')->name('update');
        Route::delete('/destroy/{purchasePayment}', 'PurchasePaymentsController@destroy')->name('destroy');
    });
});

Route::group(['middleware' => 'auth'], function () {
    // Generate PDF
    Route::get('/purchase-returns/pdf/{id}', 'DocumentPdfController@purchaseReturn')->whereNumber('id')->name('purchase-returns.pdf');
    // Purchase Returns
    Route::resource('purchase-returns', 'PurchasesReturnController');
    // Payments
    Route::group(['prefix' => 'purchase-return-payments', 'as' => 'purchase-return-payments.'], function () {
        Route::get('/{purchase_return_id}', 'PurchaseReturnPaymentsController@index')->name('index');
        Route::get('/{purchase_return_id}/create', 'PurchaseReturnPaymentsController@create')->name('create');
        Route::post('/store', 'PurchaseReturnPaymentsController@store')->name('store');
        Route::get('/{purchase_return_id}/edit/{purchaseReturnPayment}', 'PurchaseReturnPaymentsController@edit')->name('edit');
        Route::patch('/update/{purchaseReturnPayment}', 'PurchaseReturnPaymentsController@update')->name('update');
        Route::delete('/destroy/{purchaseReturnPayment}', 'PurchaseReturnPaymentsController@destroy')->name('destroy');
    });
});

Route::group(['middleware' => 'auth'], function () {
    // POS
    Route::get('/app/pos', 'PosController@index')->name('app.pos.index');
    // Generate PDF
    Route::get('/sales/pdf/{id}', 'DocumentPdfController@sale')->whereNumber('id')->name('sales.pdf');
    Route::get('/sales/pos/pdf/{id}', 'DocumentPdfController@posReceipt')->whereNumber('id')->name('sales.pos.pdf');
    // Sales
    Route::resource('sales', 'SaleController');
    // Payments
    Route::group(['prefix' => 'sale-payments', 'as' => 'sale-payments.'], function () {
        Route::get('/{sale_id}', 'SalePaymentsController@index')->name('index');
        Route::get('/{sale_id}/create', 'SalePaymentsController@create')->name('create');
        Route::post('/store', 'SalePaymentsController@store')->name('store');
        Route::get('/{sale_id}/edit/{salePayment}', 'SalePaymentsController@edit')->name('edit');
        Route::patch('/update/{salePayment}', 'SalePaymentsController@update')->name('update');
        Route::delete('/destroy/{salePayment}', 'SalePaymentsController@destroy')->name('destroy');
    });
});

Route::group(['middleware' => 'auth'], function () {
    // Generate PDF
    Route::get('/sale-returns/pdf/{id}', 'DocumentPdfController@saleReturn')->whereNumber('id')->name('sale-returns.pdf');
    // Sale Returns
    Route::resource('sale-returns', 'SalesReturnController');
    // Payments
    Route::group(['prefix' => 'sale-return-payments', 'as' => 'sale-return-payments.'], function () {
        Route::get('/{sale_return_id}', 'SaleReturnPaymentsController@index')->name('index');
        Route::get('/{sale_return_id}/create', 'SaleReturnPaymentsController@create')->name('create');
        Route::post('/store', 'SaleReturnPaymentsController@store')->name('store');
        Route::get('/{sale_return_id}/edit/{saleReturnPayment}', 'SaleReturnPaymentsController@edit')->name('edit');
        Route::patch('/update/{saleReturnPayment}', 'SaleReturnPaymentsController@update')->name('update');
        Route::delete('/destroy/{saleReturnPayment}', 'SaleReturnPaymentsController@destroy')->name('destroy');
    });
});

Route::group(['middleware' => 'auth'], function () {
    // Generate PDF
    Route::get('/quotations/pdf/{id}', 'DocumentPdfController@quotation')->whereNumber('id')->name('quotations.pdf');
    // Send Quotation Mail
    Route::get('/quotation/mail/{quotation}', 'SendQuotationEmailController')->name('quotation.email');
    // Sales Form Quotation
    Route::get('/quotation-sales/{quotation}', 'QuotationSalesController')->name('quotation-sales.create');
    // quotations
    Route::resource('quotations', 'QuotationController');
});

Route::group(['middleware' => 'auth'], function () {
    // Devis → Bon de Commande → Commande → Facture workflow.

    // Devis → Bon de Commande
    Route::post('/quotations/{quotation}/convert-to-bon-commande', 'Convert\QuotationToBonCommandeController')
        ->name('quotations.convert');

    // Bon de Commande
    Route::resource('bon-commandes', 'BonCommandeController')
        ->parameters(['bon-commandes' => 'bonCommande'])
        ->only(['index', 'show', 'edit', 'update', 'destroy']);
    Route::post('/bon-commandes/{bonCommande}/confirm', 'BonCommandeController@confirm')->name('bon-commandes.confirm');
    Route::post('/bon-commandes/{bonCommande}/cancel', 'BonCommandeController@cancel')->name('bon-commandes.cancel');

    // Bon de Commande → Commande
    Route::post('/bon-commandes/{bonCommande}/convert-to-commande', 'Convert\BonCommandeToCommandeController')
        ->name('bon-commandes.convert');

    // Commande
    Route::resource('commandes', 'CommandeController')
        ->parameters(['commandes' => 'commande'])
        ->only(['index', 'show', 'destroy']);
    Route::post('/commandes/{commande}/confirm', 'CommandeController@confirm')->name('commandes.confirm');

    // Commande → Facture (Sale)
    Route::post('/commandes/{commande}/generate-facture', 'Convert\CommandeToFactureController')
        ->name('commandes.convert');

    // Devis → Commande (direct, shorter path)
    Route::post('/quotations/{quotation}/convert-to-commande', 'Convert\QuotationToCommandeController')
        ->name('quotations.convert-commande');

    // Commande → Bon de Livraison
    Route::post('/commandes/{commande}/convert-to-bon-livraison', 'Convert\CommandeToBonLivraisonController')
        ->name('commandes.convert-bon-livraison');

    // Commande → Bon de Sortie (consignment / dépôt-vente)
    Route::post('/commandes/{commande}/convert-to-stock-exit', 'Convert\CommandeToStockExitController')
        ->name('commandes.convert-stock-exit');

    // Bon de Livraison
    Route::resource('bon-livraisons', 'BonLivraisonController')
        ->parameters(['bon-livraisons' => 'bonLivraison'])
        ->only(['index', 'show', 'destroy']);
    Route::post('/bon-livraisons/{bonLivraison}/deliver', 'BonLivraisonController@deliver')->name('bon-livraisons.deliver');

    // Bon de Livraison → Facture (Sale)
    Route::post('/bon-livraisons/{bonLivraison}/generate-facture', 'Convert\BonLivraisonToFactureController')
        ->name('bon-livraisons.convert');
});

Route::group(['middleware' => 'auth'], function () {
    // User Profile
    Route::get('/user/profile', 'ProfileController@edit')->name('profile.edit');
    Route::patch('/user/profile', 'ProfileController@update')->name('profile.update');
    Route::patch('/user/password', 'ProfileController@updatePassword')->name('profile.update.password');
    // Users
    Route::resource('users', 'UsersController')->except('show');
    // Roles
    Route::resource('roles', 'RolesController')->except('show');
});

Route::group(['middleware' => 'auth', 'namespace' => '\\'], function () {
    // System status — health checks & backup status (access_system_monitoring).
    Route::get('/system-status', SystemStatus::class)->name('system-status.index');
    Route::get('/system-status/backups/{disk}/download', BackupDownloadController::class)->name('system-status.backups.download');
});

Route::group(['middleware' => 'auth'], function () {
    // Activity Logs
    Route::get('/activity-logs', 'ActivityController@index')->name('activity-logs.index');
    Route::get('/activity-logs/{activity}', 'ActivityController@show')->name('activity-logs.show');
});

Route::group(['middleware' => 'auth', 'prefix' => 'reports'], function () {
    // Periodic Summary Report (bilan par jour / semaine / mois)
    Route::get('/periodic-summary-report', 'ReportsController@periodicSummaryReport')
        ->name('periodic-summary-report.index');
    // Benefit Report (paid sales minus cost of goods and periodic charges)
    Route::get('/benefit-report', 'ReportsController@benefitReport')
        ->name('benefit-report.index');
    // Profit Loss Report
    Route::get('/profit-loss-report', 'ReportsController@profitLossReport')
        ->name('profit-loss-report.index');
    // Payments Report
    Route::get('/payments-report', 'ReportsController@paymentsReport')
        ->name('payments-report.index');
    // Sales Report
    Route::get('/sales-report', 'ReportsController@salesReport')
        ->name('sales-report.index');
    // Purchases Report
    Route::get('/purchases-report', 'ReportsController@purchasesReport')
        ->name('purchases-report.index');
    // Sales Return Report
    Route::get('/sales-return-report', 'ReportsController@salesReturnReport')
        ->name('sales-return-report.index');
    // Purchases Return Report
    Route::get('/purchases-return-report', 'ReportsController@purchasesReturnReport')
        ->name('purchases-return-report.index');
    // Inventory Valuation Report
    Route::get('/inventory-valuation-report', 'ReportsController@inventoryValuationReport')
        ->name('inventory-valuation-report.index');
    // Low Stock Report
    Route::get('/low-stock-report', 'ReportsController@lowStockReport')
        ->name('low-stock-report.index');
    // High Stock Report
    Route::get('/high-stock-report', 'ReportsController@highStockReport')
        ->name('high-stock-report.index');
    // Stock Movement Report
    Route::get('/stock-movement-report', 'ReportsController@stockMovementReport')
        ->name('stock-movement-report.index');
    // Fast / Slow Moving Products Report
    Route::get('/product-movement-report', 'ReportsController@productMovementReport')
        ->name('product-movement-report.index');
    // VAT Return (déclaration de TVA)
    Route::get('/vat-return-report', 'ReportsController@vatReturnReport')
        ->name('vat-return-report.index');
    // Expenses by Vehicle Report
    Route::get('/expense-by-vehicle-report', 'ReportsController@expenseByVehicleReport')
        ->name('expense-by-vehicle-report.index');
    // Expenses by Driver Report
    Route::get('/expense-by-driver-report', 'ReportsController@expenseByDriverReport')
        ->name('expense-by-driver-report.index');
});

Route::group(['middleware' => 'auth'], function () {
    // Dropzone
    Route::post('/dropzone/upload', 'UploadController@dropzoneUpload')->name('dropzone.upload');
    Route::post('/dropzone/delete', 'UploadController@dropzoneDelete')->name('dropzone.delete');
    // Filepond
    Route::post('/filepond/upload', 'UploadController@filepondUpload')->name('filepond.upload');
    Route::delete('/filepond/delete', 'UploadController@filepondDelete')->name('filepond.delete');
});
