<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('home');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::group(['middleware' => 'auth'], function () {

    Route::get('/sync-products-data', 'SyncDataController@syncProductsData');
    Route::get('/sync-category-data', 'SyncDataController@syncCategoryData');
    Route::get('/sync-subcategory-data', 'SyncDataController@syncSubCategoryData');
    Route::get('/sync-sales-data', 'SyncDataController@syncSalesData');
    Route::get('/sync-buys-data', 'SyncDataController@syncBuysData');
    Route::get('/sync-customers-data', 'SyncDataController@syncCustomersData');
    Route::get('/sync-suppliers-data', 'SyncDataController@syncSuppliersData');
    Route::get('/sync-transaction-data', 'SyncDataController@syncTransactionData');
    Route::get('/sync-bank-accounts-data', 'SyncDataController@syncBankAccountsData');
    Route::get('/sync-expense-data', 'SyncDataController@syncExpenseData');
    Route::get('/sync-income-data', 'SyncDataController@syncIncomeData');

    Route::get('/get-products', 'ProductController@getApiProducts');

    //company profile for invoice
    Route::get('/company/profile/page','BackendController@companyProfilePage');
    Route::get('/edit/profile/data/{id}','BackendController@editProfileData');
    Route::post('/add/company/profile/from/modal','BackendController@addCompanyData');

    //Role Management
    Route::get('/user/role/list','UserController@userRoleList');
    Route::get('add/user/role','UserController@addUserRole');
    Route::post('store/user/role','UserController@storeUserRole');
    Route::get('/user/list/view','UserController@userListsView');
    Route::get('/add/user','UserController@addUser');
    Route::post('/store/user','UserController@storeUser'); 
    Route::get('/edit/user/{id}','UserController@editUser');
    Route::post('/update/user','UserController@updateUser'); 

    //POS Management
    Route::get('/customers/list/view','BackendController@customersListsView');
    Route::get('/model/get/customer/data/{id}','BackendController@getCustomerDataForModel');
    Route::post('/add/customer/from/modal','BackendController@editCustomerFromModel');
    Route::get('/customer/active/status/{id}','BackendController@customerActiveStatus');
    Route::get('/delete/customer/{id}','BackendController@deleteCustomer');

    Route::get('/supplier/list/view','BackendController@supplierListsView');
    Route::get('/model/get/supplier/data/{id}','BackendController@getSupplierDataForModel');
    Route::post('/add/supplier/from/modal','BackendController@editSupplierFromModel');
    Route::get('/supplier/active/status/{id}','BackendController@supplierActiveStatus');
    Route::get('/delete/supplier/{id}','BackendController@deleteSupplier');

    Route::get('/employee/list/view','BackendController@employeeListsView');
    Route::get('/model/get/employee/data/{id}','BackendController@getEmployeeDataForModel');
    Route::post('/add/employee/from/modal','BackendController@editEmployeeFromModel');
    Route::get('/employee/active/status/{id}','BackendController@employeeActiveStatus');
    Route::get('/delete/employee/{id}','BackendController@deleteEmployee');

    //categpry-subcategory
    Route::get('/category/subcategory/view','CategorySubcategoryController@viewCategorySubcategory');
    Route::post('/add/new/category','CategorySubcategoryController@addNewCategory');
    Route::get('/model/get/category/data/{id}','CategorySubcategoryController@getCategoryDataForModal');
    Route::post('/add/category/from/modal','CategorySubcategoryController@editCategoryFromModel');
    Route::get('/delete/category/{id}','CategorySubcategoryController@deleteCateory');
    Route::post('/add/new/subcategory','CategorySubcategoryController@addNewSubcategory');
    Route::get('/delete/subcategory/{id}','CategorySubcategoryController@deleteSubcateory');
    Route::get('/findsubWithcatId/{id}','CategorySubcategoryController@findsubWithcatId');

    //Product Management
    Route::get('/add/product/page','ProductController@addProductPage');
    Route::post('/add/new/product','ProductController@addNewProduct');
    Route::get('/view/product','ProductController@viewProduct');
    Route::get('/model/get/product/data/{id}','ProductController@getProductDataForModel');
    Route::get('/model/get/product/barcode/{id}','ProductController@getProductBarcodeForModel');
    Route::post('/add/product/from/modal','ProductController@editProductFromModel');
    Route::get('/delete/product/{id}','ProductController@deleteProduct');
    Route::get('/search/product','ProductController@searchProduct');
    Route::get('/category/wise/stock/page','ProductController@stockPage');
    Route::get('/filter/product/by/category/{id}','ProductController@filterProduct');
    Route::get('import/product','ProductController@importProduct');
    Route::post('add/import/product','ProductController@addImportProduct');
    Route::get('/print/barcode/{product_id}/{print_qty}', 'ProductController@printBarcode');
    Route::post('/get/product/barcode/', 'ProductController@getProductBarcode');
    Route::get('/product/detail/{id}', 'ProductController@productDetail');
    Route::get('/product/stock/', 'ProductController@productStock');
    Route::post('/get/supplier/', 'ProductController@geAllSupplier')->name('search.suppliers');
    Route::post('/get/customers/', 'ProductController@geAllCustomer')->name('search.customers');


    //Buying Routes
    Route::get('/buy/new/product','BuyController@buyPage');
    Route::get('/search/product/for/buy/billing','BuyController@searchResult');
    Route::get('/add/product/to/before/buy/{id}','BuyController@addProductToBeforeBuy');
    Route::get('/delete/from/before/buy/{id}','BuyController@deleteFromBeforeBuy');
    Route::post('/add/to/buy','BuyController@addToBuy');
    Route::get('/buying/history/page','BuyController@buyingHistoryPage');
    Route::get('/buying/due/page','BuyController@buyingDuePage');
    Route::get('/model/get/buy/due/data/{id}','BuyController@getBuyDataForModal');
    Route::post('/add/buy/due/from/modal','BuyController@editBuyFromModel');
    Route::get('/print/single/buy/{id}','BuyController@printSingleBuy');
    Route::get('/print/single/buy/due/list/{id}','BuyController@printSingleBuyDueList');
    Route::get('/register/supplier/page','BuyController@registerSupplier');
    Route::post('/vendor/registration','BuyController@registerVendor');
    Route::get('/generate/buy/report/page','BuyController@generateBuyReportPage');
    Route::post('/filter/buy/by/date','BuyController@filterBuyByDate');
    Route::post('/filter/buys/report/by/date/pdf','BuyController@filterBuyByDatePDF');
    Route::get('/delete/buy/all/{id}/{user_id}','BuyController@deleteBuy');
    Route::post('/vendor/registerVendorModal','BuyController@registerVendorModal');
    Route::post('/customer/registerCustomerModal','SaleController@registerCustomerModal');
    Route::get('/buy/invoice/detail/{saleId}/{customerId}', 'BuyController@buyInvoiceDetail');

    Route::get('/findSupplierDueById/{id}','BuyController@findSupplierDueWhileBuy');
    Route::get('/findCustomerDueById/{id}','SaleController@findCustomerDueWhileSale');

    Route::get('/customers/advance/payment', 'BackendController@addAdvancePayment');
    Route::post('/customers/advance/payment/save', 'BackendController@saveAdvancePayment');

    //sale Routes
    Route::get('/sale/new/product','SaleController@salePage');
    Route::get('/sale/invoice/edit/{saleId}/{customerId}', 'SaleController@saleEditPage');
    Route::get('/search/product/for/sale/billing','SaleController@searchResult');
    Route::get('/add/product/to/before/sale/{id}','SaleController@addProductToBeforeSale');
    Route::get('/delete/from/before/sale/{id}','SaleController@deleteFromBeforeSale');
    Route::get('/search/customer/for/new/sale','SaleController@searchCustomerForNewSale');
    Route::get('/customer/id/from/customer/name','SaleController@customerIDfromName');
    Route::post('/customer/registration/using/modal','SaleController@customerRegistationModal');
    Route::post('/add/to/sale','SaleController@addToSale');
    Route::post('/edit/to/sale','SaleController@editToSale');
    Route::post('return/to/sale','SaleController@returnToSale');
    Route::get('/salling/history/page','SaleController@SallingHistoryPage');
    Route::get('/model/get/sale/data/{id}','SaleController@getSaleDataForModal');
    Route::post('/add/sale/from/modal','SaleController@editSaleFromModel');
    Route::get('/print/single/sale/{id}','SaleController@printSingleSale');
    Route::get('/print/single/sale/due/list/{id}','SaleController@printSingleSaleDueList');
    Route::get('/delete/sale/all/{id}/{user_id}','SaleController@deleteSale');
    Route::get('/salling/due/page','SaleController@sallingDuePage');
    Route::get('/register/customer/page','SaleController@registerCustomerPage');
    Route::post('/customer/registration','SaleController@registerCustomer');
    Route::get('/register/employee/page','SaleController@registerEmployeePage');
    Route::post('/employee/registration','SaleController@registerEmployee');
    Route::get('/generate/sale/report/page','SaleController@generateSaleReportPage');
    Route::post('/filter/sale/by/date','SaleController@filterSaleByDate');
    Route::post('/filter/sales/report/by/date/pdf','SaleController@filterSaleByDatePDF');
    Route::get('/customer/sales/report', 'SaleController@customerSalesReport');
    Route::get('/employee/sales/report', 'SaleController@employeeSalesReport');
    Route::get('/customer/sale/detail/{id}', 'SaleController@customerSaleDetail');
    Route::get('/supplier/buy/detail/{id}', 'BuyController@supplierBuyDetail');
    Route::get('/print/customer/sale/detail/{saleId}/{customerId}', 'SaleController@printCustomerSaleDetail');
    Route::get('/sale/invoice/detail/{saleId}/{customerId}', 'SaleController@saleInvoiceDetail');
    Route::get('/sale/invoice/return/{saleId}/{customerId}', 'SaleController@saleInvoiceReturn'); 
    Route::get('/return/sale', 'SaleController@saleReturnById');
    Route::post('/return/sale/byid', 'SaleController@getSaleReturnById');

    Route::get('/findSupplierSaleDueById/{id}','SaleController@findSupplierDueWhileSale');
    Route::get('/get/sale/payment/{id}','SaleController@getSalePayment');
    Route::post('/add/sale/payment','SaleController@addSalePayment');
    
    Route::get('/get/customer/duedata/{id}','SaleController@getCustomerDueData');
    Route::post('/add/customer/due/payment','SaleController@addCustomerDuePayment');
    
    Route::get('/getProductSearch','ProductController@getProductSearch')->name('getProductSearch');
    Route::get('/getProductSearchSale','ProductController@getProductSearchSale')->name('getProductSearchSale');


    //supplier details
    Route::get('/supplier/track/records','UserController@supplierDetails');
    Route::get('/print/supplier/payment/list/{id}','UserController@printSupplierPaymentList');

    Route::get('settings','SettingsController@settings');
    Route::post('update/setting','SettingsController@updateSettings')->name('updateSettings');

    Route::get('/getBankAccounts', 'BankAccountsController@getBankAccountsList'); 
    Route::get('/bank/account/detail/{id}', 'BankAccountsController@getBankAccountsDetail'); 
    Route::post('/add/bank/account','BankAccountsController@addNewBankAccount');
    Route::get('/getTransaction', 'BankAccountsController@getTransactionList'); 
    Route::get('/addTransaction', 'BankAccountsController@addTransaction');
    Route::post('/store/transaction','BankAccountsController@storeTransaction'); 
    
    Route::get('/income/list', 'BankAccountsController@getIncomeList'); 
    Route::get('add/income', 'BankAccountsController@addIncome'); 
    Route::post('store/income', 'BankAccountsController@storeIncome'); 

    Route::get('/expense/list', 'BankAccountsController@getExpenseList'); 
    Route::get('add/expense', 'BankAccountsController@addExpense'); 
    Route::post('store/expense', 'BankAccountsController@storeExpense'); 

    Route::get('/income/edit/{id}', 'BankAccountsController@editIncome'); 
    Route::get('delete/income/{id}','BankAccountsController@deleteIncome');
    Route::get('delete/expense/{id}','BankAccountsController@deleteExpense');
    

    
});
