<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\SalesController;
use App\Http\Controllers\CustomerPriceMapController;
use App\Http\Controllers\DueController;
use App\Http\Controllers\ExponseItemController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ExternalDebtsController;
use App\Http\Controllers\GoodsReceiptsController;
use App\Http\Controllers\La7amatInvController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PriceMappingController;
use App\Http\Controllers\ProfitItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StoreHouseController;
use App\Http\Controllers\Supplier\InvoicePurchaseController;
use App\Http\Controllers\Supplier\SupplierController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\WalletsController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WelcomeController;
use App\Models\InvoiceProductCost;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/export/products', [ExportController::class, 'exportProducts'])->name('export.products');
Route::get('/export/categories', [ExportController::class, 'exportCategories'])->name('export.categories');
Route::post('import/products', [ExportController::class, 'ImportProducts'])->name('import.products');
Route::post('import/categories', [ExportController::class, 'ImportCategories'])->name('import.categories');

Route::group(['middleware' => ['auth']], function(){
    Route::get('/', [WelcomeController::class, 'index'])->name('home');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/sales-chart', [DashboardController::class, 'salesChart'])->name('dashboard.sales.chart');
    Route::post('getWallets', [WarehouseController::class, 'getWalletByWarhouse'])->name('getWallets');
    Route::get('getStockProducts', [StockController::class, 'getStockProducts'])->name('getStockProducts');
    Route::get('getStockLa7amat', [StockController::class, 'getStockLa7amat'])->name('getStockLa7amat');
    Route::post('getStocks', [StockController::class, 'getStocks'])->name('getStocks');
    Route::post('get-subcategories', [CategoryController::class, 'getSubcategories'])->name('getSubcategories');
    Route::get('/get-all-hierarchical-categories', [CategoryController::class, 'getAllHierarchicalCategories'])->name('getAllHierarchicalCategories');
    Route::post('getWalletBalance', [WalletsController::class, 'getWalletBalance'])->name('getWalletBalance');
    Route::get('getUnits', [UnitController::class, 'getUnits'])->name('getUnits');
    Route::post('getProducts', [ProductController::class, 'getProducts'])->name('getProducts');
    Route::get('getSizes', [SizeController::class, 'getSizes'])->name('getSizes');
    Route::post('/dashboard/profit-loss-chart', [DashboardController::class, 'profitLossChart'])
    ->name('profit.loss.chart');
});

Route::group(['middleware' => ['auth', 'CheckAppActive']], function(){     
    // warehouse 
    Route::get('warehouse/index', [WarehouseController::class, 'index'])->name('warehouse.index');
    Route::get('warehouse/add', [WarehouseController::class, 'add'])->name('warehouse.add');
    Route::post('warehouse/store', [WarehouseController::class, 'store'])->name('warehouse.store');
    Route::post('warehouse/update', [WarehouseController::class, 'update'])->name('warehouse.update');
    Route::post('warehouse/sync', [WarehouseController::class, 'walltetsSync'])->name('wallets.sync');
    Route::get('warehouse/{id}/transactions/show', [WarehouseController::class, 'showTransactions'])->name('warehouse.transactions');
    Route::post('warehouse/transfer', [WarehouseController::class, 'transfer'])->name('warehouse.transfer');
    Route::post('warehouse/transactions/filter', [WarehouseController::class, 'filter'])->name('warehouse.transactions.filter');

    // wallets
    Route::get('wallets/index', [WalletsController::class, 'index'])->name('wallets.index');
    Route::post('wallet/store', [WalletsController::class, 'store'])->name('wallet.store');
    Route::post('wallet/update', [WalletsController::class, 'update'])->name('wallet.update');
    Route::get('warehouse/wallets/sync', [WalletsController::class, 'sync'])->name('wallet.sync');
    Route::post('warehouse/wallets/sync', [WalletsController::class, 'syncStore'])->name('wallet.sync.store');
    Route::post('wallet/balance/add', [WalletsController::class, 'addBalance'])->name('wallet.balance.store');
    Route::get('wallet/{id}/trnsactions/show', [WalletsController::class, 'transactions'])->name('wallet.transactions.show');
    Route::post('wallets/transfer', [WalletsController::class, 'transfer'])->name('wallet.transfer');
    Route::post('wallet/transactions/filter', [WalletsController::class, 'filter'])->name('wallet.transactions.filter');
    Route::get('/warehouseDefault/wallets', [WalletsController::class, 'getWallets'])->name('wallets.get');

    // stores 
    Route::get('storesHouse/index', [StoreHouseController::class, 'index'])->name('storesHouse.index');
    Route::get('storesHouse/add', [StoreHouseController::class, 'add'])->name('storesHouse.add');
    Route::post('storesHouse/store', [StoreHouseController::class, 'store'])->name('storesHouse.store');
    
    // stocks
    Route::get('store/{store_id}/stocks', [StockController::class, 'index'])->name('stocks.view');
    Route::get('store/{store_id}/add-stock', [StockController::class, 'addStock'])->name('stock.add');
    Route::post('store/store-stock', [StockController::class, 'storeStock'])->name('stock.store');
    Route::get('store/{store_id}/stock/{stock_id}', [StockController::class, 'show'])->name('stock.show');
    Route::post('stock/filter', [StockController::class, 'stockFilter'])->name('stock.filter');
    Route::post('stock/transction/filter', [StockController::class, 'transctionFilter'])->name('transction.filter');
    Route::post('/get-product-cost', [StockController::class, 'getProductCost'])
    ->name('getProductCost');

    // goods_receipts
    Route::get('goods_receipts/index', [GoodsReceiptsController::class, 'index'])->name('goods.view');
    Route::get('goods_receipts/add', [GoodsReceiptsController::class, 'add'])->name('goods.add');
    Route::post('goods_receipts/store', [GoodsReceiptsController::class, 'store'])->name('goods.store');
    Route::get('good_receipt/view', [GoodsReceiptsController::class, 'exportPDF'])->name('goods.export.PDF');
    // Route::get('good_receipt/edit', [GoodsReceiptsController::class, 'edit'])->name('good.edit');
    // Route::post('good_receipt/update', [GoodsReceiptsController::class, 'update'])->name('good.update');
    Route::post('good_receipt/delete', [GoodsReceiptsController::class, 'delete'])->name('good.delete');
    Route::post('getRelatedList', [GoodsReceiptsController::class, 'getRelatedList'])->name('getRelatedList');
    Route::post('getInvList', [GoodsReceiptsController::class, 'getInvList'])->name('getInvList');
    Route::post('getItems', [GoodsReceiptsController::class, 'getItemByInvCode'])
        ->name('getItemByInvCode');    

    // add product to stores
    Route::post('stock/store', [StoreHouseController::class, 'addProduct'])->name('addProduct');

    // units
    Route::get('units/index', [UnitController::class, 'index'])->name('units.index');
    Route::post('units/store', [UnitController::class, 'store'])->name('units.store');
    Route::post('units/update', [UnitController::class, 'update'])->name('units.update');
    Route::post('units/delete', [UnitController::class, 'delete'])->name('units.delete');
    
    // category
    Route::get('category/list', [CategoryController::class, 'index'])->name('category.index');
    Route::post('category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::post('category/update', [CategoryController::class, 'update'])->name('category.update');
    Route::post('category/delete', [CategoryController::class, 'delete'])->name('category.delete');

    // products
    Route::get('products/index', [ProductController::class, 'index'])->name('product.index');
    Route::get('product/add', [ProductController::class, 'add'])->name('product.add');
    Route::get('product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('product/store', [ProductController::class, 'store'])->name('product.store');
    Route::post('product/update', [ProductController::class, 'update'])->name('product.update');
    Route::post('product/delete', [ProductController::class, 'delete'])->name('product.delete');
    Route::post('product/filter', [ProductController::class, 'filterProduct'])->name('product.filter');
    Route::get('products/price/show', [ProductController::class, 'showPrice'])->name('product.Price.show');
    Route::post('product/cost/set', [ProductController::class, 'setCost'])->name('product.setCost');
    Route::post('product/price/filter', [ProductController::class, 'filterPrice'])->name('product.Price.filter');
    
    // suppliers
    Route::get('suppliers/list', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('suppliers/{id}/Account', [SupplierController::class, 'showAccount'])->name('supplier.account.show');
    Route::get('suppliers/{id}/profile', [SupplierController::class, 'profile'])->name('supplier.profile');
    Route::get('supplier/add', [SupplierController::class, 'add'])->name('supplier.add');
    Route::get('supplier/edit/{id}', [SupplierController::class, 'edit'])->name('supplier.edit');
    Route::post('supplier/update', [SupplierController::class, 'update'])->name('supplier.update');
    Route::post('supplier/store', [SupplierController::class, 'store'])->name('supplier.store');
    Route::get('/suppliers/template', [SupplierController::class, 'downloadTemplate'])->name('download.supplier.Template');
    Route::post('/suppliers/import', [SupplierController::class, 'importSuppliers'])->name('import.supplier');
    Route::post('suppliers/Data/export', [SupplierController::class, 'exportData'])->name('supplier.data.export');
    Route::post('supplier/account/export', [SupplierController::class, 'exportAccount'])->name('supplier.account.export');
    Route::post('supplier/delete', [SupplierController::class, 'delete'])->name('supplier.delete');
    Route::post('supplier/payment/search', [SupplierController::class, 'searchPayement'])->name('supplier.payment.filter');

    // supplier price maps
    Route::get('suppliers/price/map', [PriceMappingController::class, 'index'])->name('supplier.price.map');
    Route::get('supplier/{id}/price/add', [PriceMappingController::class, 'add'])->name('supplier.price.add');
    Route::post('suppliers/price/sync', [PriceMappingController::class, 'sync'])->name('supplier.price.sync');
    Route::post('suppliers/price/update', [PriceMappingController::class, 'updatePrice'])->name('supplier.price.update');
    Route::get('getSuppliers', [PriceMappingController::class, 'getSuppliers'])->name('getSuppliers');
    Route::get('supplier-price', [PriceMappingController::class, 'getSupplierPrice'])->name('supplier.price.get');

    // invoices purchases
    Route::get('suppliers/invoices', [InvoicePurchaseController::class, 'index'])->name('supplier.invoice.index');
    Route::get('suppliers/invoices/add', [InvoicePurchaseController::class, 'add'])->name('supplier.invoice.add');
    Route::get('supplier/{id}/invoice/add', [InvoicePurchaseController::class, 'add'])->name('supplier.target.invoice.add');
    Route::post('suppliers/invoices/store', [InvoicePurchaseController::class, 'store'])->name('supplier.invoice.store');
    Route::get('supplier/invoice/edit/{id}', [InvoicePurchaseController::class, 'edit'])->name('supplier.invoice.edit');
    Route::post('suppliers/invoices/update', [InvoicePurchaseController::class, 'update'])->name('supplier.invoice.update');
    Route::get('supplier/invoice/{code}/show', [InvoicePurchaseController::class, 'show'])->name('supplier.invoice.show');
    Route::post('supplier/invoice/delete', [InvoicePurchaseController::class, 'deleteInv'])->name('supplier.invoice.delete');
    Route::get('supplier/invoice/{id}/download', [InvoicePurchaseController::class, 'download'])->name('supplier.invoice.download');
    Route::post('supplier/invoice/payment', [InvoicePurchaseController::class, 'payment'])->name('supplier.invoice.payment');
    Route::post('supplier/invoice/payment/update', [InvoicePurchaseController::class, 'paymentUpdate'])->name('supplier.invoice.payment.update');
    Route::post('supplier/invoice/payment/delete', [InvoicePurchaseController::class, 'paymentDelete'])->name('supplier.invoice.payment.delete');
    Route::post('supplier/invoice/filter', [InvoicePurchaseController::class, 'filter'])->name('supplier.invoice.filter');
    Route::post('supplier/invoices/filterBy', [InvoicePurchaseController::class, 'filterBySupplier'])->name('filterBySupplier');
    
    // مبيعات الموردين
    Route::get('supplier/sales/add', [InvoicePurchaseController::class, 'addSales'])->name('supplier.sales.add');
    Route::post('supplier/sales/store', [InvoicePurchaseController::class, 'storeSales'])->name('supplier.sales.store');
    Route::get('supplier/sales/edit', [InvoicePurchaseController::class, 'editSales'])->name('supplier.sales.edit');
    Route::post('supplier/sales/update', [InvoicePurchaseController::class, 'updateSales'])->name('supplier.sales.update');
    Route::post('supplier/sales/delete', [InvoicePurchaseController::class, 'deleteSales'])->name('supplier.sales.delete');
    Route::get('supplier/sales/show', [InvoicePurchaseController::class, 'showInv'])->name('supplier.sales.show');

    // Invoices Return 
    Route::get('supplier/returned-invoices', [InvoicePurchaseController::class, 'returnedInvoices'])->name('supplier.returned.invoices');
    Route::post('supplier/returned-invoices/filter', [InvoicePurchaseController::class, 'filterReturn'])->name('supplier.returned_invoices.filter');


    // setting 
    Route::get('setting', [SettingController::class, 'setting'])->name('setting.show');
    Route::post('setting/update', [SettingController::class, 'updateSetting'])->name('setting.update');
    
    // profile 
    Route::get('profile/view', [SettingController::class, 'profile'])->name('profile.view');
    Route::post('profile/update', [SettingController::class, 'updateProfile'])->name('profile.update');

    // sizes
    Route::get('sizes/index', [SizeController::class, 'index'])->name('size.index');
    Route::post('sizes/store', [SizeController::class, 'store'])->name('size.store');
    Route::post('sizes/update', [SizeController::class, 'update'])->name('size.update');
    Route::post('sizes/delete', [SizeController::class, 'delete'])->name('size.delete');

    // Expenses
    Route::get('Expenses/items', [ExponseItemController::class, 'index'])->name('expenses.items');
    Route::get('Expenses/item/add', [ExponseItemController::class, 'add'])->name('expenses.item.add');
    Route::get('Expenses/item/{id}/edit', [ExponseItemController::class, 'edit'])->name('expenses.item.edit');
    Route::post('Expenses/item/store', [ExponseItemController::class, 'store'])->name('expenses.item.store');
    Route::post('Expenses/item/update', [ExponseItemController::class, 'update'])->name('expenses.item.update');
    Route::post('Expenses/item/delete', [ExponseItemController::class, 'delete'])->name('expenses.item.delete');
    Route::get('Expenses/item/{id}/show', [ExponseItemController::class, 'show'])->name('expenses.item.show');
    Route::post('Expenses/item/payment', [ExponseItemController::class, 'payment'])->name('expenses.item.payment');
    Route::post('Expenses/item/due', [ExponseItemController::class, 'addDue'])->name('expenses.item.due.add');
    
    // profits
    Route::get('profit/items', [ProfitItemController::class, 'index'])->name('profit.item.view');
    Route::post('profit/item/store', [ProfitItemController::class, 'store'])->name('profit.item.store');
    Route::post('profit/item/update', [ProfitItemController::class, 'update'])->name('profit.item.update');
    Route::get('profit/item/{id}/show', [ProfitItemController::class, 'show'])->name('profit.item.show');
    Route::post('profit/item/delete', [ProfitItemController::class, 'delete'])->name('profit.item.delete');
    Route::post('profit/item/filter', [ProfitItemController::class, 'filter'])->name('getprofit');

    // external debts
    Route::get('external/debts/show', [ExternalDebtsController::class, 'index'])->name('external.debts');
    
    // dues
    Route::get('dues/show', [DueController::class, 'index'])->name('dues.show');

    // customers
    Route::get('customers/index', [CustomerController::class, 'index'])->name('customer.index');
    Route::get('customers/{id}/profile', [CustomerController::class, 'profile'])->name('customer.profile');
    Route::get('customer/add', [CustomerController::class, 'add'])->name('customer.add');
    Route::post('customer/store', [CustomerController::class, 'store'])->name('customer.store');
    Route::get('customer/edit/{id}', [CustomerController::class, 'edit'])->name('customer.edit');
    Route::post('customer/update', [CustomerController::class, 'update'])->name('customer.update');
    Route::post('customer/delete', [CustomerController::class, 'delete'])->name('customer.delete');
    Route::get('customer/{id}/Account', [CustomerController::class, 'showAccount'])->name('customer.account.show');
    Route::post('customer/account/export', [CustomerController::class, 'exportAccount'])->name('customer.account.export');
    Route::get('customer/template', [CustomerController::class, 'downloadTemplate'])->name('download.customer.Template');
    Route::post('customer/import', [CustomerController::class, 'importData'])->name('import.customer');
    Route::get('customer-price', [PriceMappingController::class, 'getCustomerPrice'])->name('customer.price.get');
    Route::post('customer/filter', [CustomerController::class, 'filter'])->name('customer.filter');
    Route::post('customer/payment/search', [CustomerController::class, 'searchPayement'])->name('customer.payment.filter');

    // customer invoices
    Route::post('customer/payment', [SalesController::class, 'payment'])->name('customer.payment');
    Route::post('customer/payment/update', [SalesController::class, 'paymentUpdate'])->name('customer.payment.update');
    Route::post('customer/payment/delete', [SalesController::class, 'paymentDelete'])->name('customer.payment.delete');
    Route::get('customer/invoices', [SalesController::class, 'index'])->name('customer.invoice.index');
    Route::get('customer/{id}/invoice/add', [SalesController::class, 'add'])->name('customer.target.invoice.add');
    Route::get('customer/invoice/add', [SalesController::class, 'add'])->name('customer.invoice.add');
    Route::post('customer/invoice/store', [SalesController::class, 'store'])->name('customer.invoice.store');
    Route::get('customer/invoice/edit/{id}', [SalesController::class, 'edit'])->name('customer.invoice.edit');
    Route::post('customer/invoice/update', [SalesController::class, 'update'])->name('customer.invoice.update');
    Route::post('customer/invoice/filter', [SalesController::class, 'filter'])->name('customer.invoice.filter');
    Route::post('customer/invoices/filterBy', [SalesController::class, 'filterByCustomer'])->name('filterByCustomer');
    Route::get('customer/invoice/{code}/show', [SalesController::class, 'show'])->name('customer.invoice.show');
    Route::post('customer/invoice/delete', [SalesController::class, 'deleteInv'])->name('customer.invoice.delete');
    Route::get('customer/returned-invoices', [SalesController::class, 'returnedInvoices'])->name('customer.returned.invoices');
    Route::post('customer/returned-invoices/filter', [SalesController::class, 'filterReturn'])->name('customer.returned_invoices.filter');
    Route::get('customer/invoice/{id}/download', [SalesController::class, 'download'])->name('customer.invoice.download');

    // customer price maps
    Route::get('customer/price/map', [CustomerPriceMapController::class, 'index'])->name('customer.price.map');
    Route::get('customer/{id}/price/add', [CustomerPriceMapController::class, 'add'])->name('customer.price.add');
    Route::post('customer/price/sync', [CustomerPriceMapController::class, 'sync'])->name('customer.price.sync');
    Route::post('customer/price/update', [CustomerPriceMapController::class, 'updatePrice'])->name('customer.price.update');
    Route::get('customer-price', [CustomerPriceMapController::class, 'getCustomerPrice'])->name('customer.price.get');
    
    // customer offers
    Route::get('customer/offer/add', [OfferController::class, 'add'])->name('customer.offer.add');
    Route::get('customer/offer/edit', [OfferController::class, 'edit'])->name('customer.offer.edit');
    Route::post('customer/offer/store', [OfferController::class, 'store'])->name('customer.offer.store');
    Route::post('customer/offer/update', [OfferController::class, 'update'])->name('customer.offer.update');
    Route::get('customer/offer/view', [OfferController::class, 'show'])->name('customer.offer.show');
    Route::post('customer/offer/statue', [OfferController::class, 'updatestatue'])->name('customer.offer.statue');
    Route::post('customer/offer/delete', [OfferController::class, 'delete'])->name('customer.offer.delete');

    // customer invoices la7amat
    Route::post('la7amat/store', [La7amatInvController::class, 'store'])->name('la7amat.store');

    // reports 
    Route::get('reports/view', [ReportController::class, 'index'])->name('reports.index');
    Route::post('getReportItem', [ReportController::class, 'getReportItem'])->name('getReportItem');
    Route::post('reports/create', [ReportController::class, 'reportCreate'])->name('reports.create');

    // backup
    Route::get('/backup', fn() => view('backup'))->name('backup.view');
    Route::post('/backup/create', [BackupController::class, 'downloadBackup'])->name('backup.create');
    Route::post('/backup/restore', [BackupController::class, 'restoreBackupFlexible'])->name('backup.restore');

    Route::get('/notifications/{id?}', [NewsController::class, 'index'])
        ->name('news.index');

    Route::get('/notifications/read/{id}', [NewsController::class, 'read'])
        ->name('news.read');

    Route::get('/notifications/read-all', [NewsController::class, 'readAll'])
        ->name('news.read.all');

    
    // جرد المخزن
    Route::get('stocks/adjustment/view', [StockController::class, 'adjustmentView'])
        ->name('adjustment.view');

    Route::get('stock/adjustment/show', [StockController::class, 'adjustmentShow'])
        ->name('adjustment.show');

    Route::get('stock/adjustment/edit', [StockController::class, 'adjustmentEdit'])
        ->name('adjustment.edit');


    Route::post('stock/adjustment/delete', [StockController::class, 'adjustmentDelete'])
        ->name('adjustment.delete');

    Route::post('stock/adjustment/filter', [StockController::class, 'adjustmentFilter'])
        ->name('adjustmentFilter');

    Route::get('/adjustment/export-pdf', [StockController::class, 'adjustmentexportPdf'])->name('adjustment.export-pdf');

    Route::get('stocks/adjustment/add', [StockController::class, 'adjustmentAdd'])
        ->name('adjustment.add');

    Route::post('getCateByStore', [StockController::class, 'getCateByStore'])
    ->name('getCateByStore');

    Route::post('getDataStocks', [StockController::class, 'getDataStocks'])
    ->name('getDataStocks');

    Route::post('saveAdjustment', [StockController::class, 'saveAdjustment'])
    ->name('saveAdjustment');

    Route::post('UpdateAdjustment', [StockController::class, 'UpdateAdjustment'])
    ->name('UpdateAdjustment');

    Route::post('getStockCost', [StockController::class, 'getStockCost'])
        ->name('getStockCost');
    
});

// setting rolls users
Route::get('users/view', [RoleController::class, 'index'])->name('users.roles');
Route::post('users/store', [RoleController::class, 'store'])->name('users.store');
Route::post('users/{id}/role', [RoleController::class, 'updateRole'])->name('users.updateRole');
Route::get('users/{id}/permissions', [RoleController::class, 'permissions'])
->name('users.permissions');
Route::post('users/permissions', [RoleController::class, 'permissionsUpdate'])
    ->name('users.permissions.update');
// Route::middleware(['role:admin'])->group(function () {
// });


Route::get('support', function () {
    return view('inactive');
})->name('support')->middleware('RedirectActive');

Route::get('app/active', function () {
    return view('active');
})->name('active');

Route::post('app/active', [SettingController::class, 'activeApp'])->name('activeApp');

Route::get('/run-migrate', function () {
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'غير مسموح لك');
    }

    Artisan::call('migrate', [
        '--force' => true,
        '--path' => 'database/migrations',
    ]);
     
    return 'تم تنفيذ migrate بنجاح ';
});

Route::get('/run-seed', function () {
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'غير مسموح لك');
    }

    Artisan::call('db:seed', ['--force' => true]);
    return 'تم تنفيذ db:seed بنجاح ';
});

Route::get('/run-migrate', function () {
    Artisan::call('migrate', ['--force' => true, '--path' => 'database/migrations', '--pretend' => false]);
    return 'تم تنفيذ migrate بنجاح ';
});

Route::get('/make-model/{name}', function ($name) {
    try {
        Artisan::call("make:model $name -mc");
        return "Model, Controller, and Migration for '{$name}' created successfully!";
    } catch (Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

require __DIR__.'/auth.php';
