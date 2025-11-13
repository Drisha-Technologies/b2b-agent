<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\SubAgentController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\WebHomeController;
//use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebHomeController::class, 'index'])->name('index');
Route::get('/agent-signup', [WebHomeController::class, 'agentSignup'])->name('agent-signup');
// Route::get('/login', [WebHomeController::class, 'agentLogin'])->name('agent-login');
Route::get('/booking', [WebHomeController::class, 'booking'])->name('booking');
Route::get('/transfer', [WebHomeController::class, 'transfer'])->name('transfer');
Route::get('/umrah-builder', [WebHomeController::class, 'umrah'])->name('umrah');
Route::get('/contact-us', [WebHomeController::class, 'contact'])->name('contact');
Route::get('/log-in', [WebHomeController::class, 'login'])->name('newLogin');
Route::get('/sign-up', [WebHomeController::class, 'signUp'])->name('signUp');
Route::get('/agent/log-in', [WebHomeController::class, 'agentLogin'])->name('agentLogin');
Route::get('/agent/sign-up', [WebHomeController::class, 'newAgentSignUp'])->name('agentSignUp');
Route::get('/profile', [WebHomeController::class, 'profile'])->name('profile');
Route::get('/hotels', [WebHomeController::class, 'hotels'])->name('hotels');
Route::get('/hotel-listing', [WebHomeController::class, 'hotelIndex'])->name('hotelListing');
Route::get('/hotel-details', [WebHomeController::class, 'hotelDetails'])->name('hotelDetails');
Route::get('/hotel-booking', [WebHomeController::class, 'hotelBooking'])->name('hotelBooking');
Route::get('/flight-hotels', [WebHomeController::class, 'flightsHotels'])->name('flightsHotels');
// Route::get('/flight-booking', [WebHomeController::class, 'flightBooking'])->name('flightBooking');
Route::get('/flight-flexi-listing', [WebHomeController::class, 'flightFlexi'])->name('flightFlexi');
Route::get('/flight-multicity-listing', [WebHomeController::class, 'flightMulticityListing'])->name('flightMulticityListing');


// Agent Registration
Route::post('/agent-create', [AgentController::class, 'createAgent'])->name('agent-create');
Route::post('/company-create', [AgentController::class, 'createCompany'])->name('company-create');
Route::post('/agent-company-create', [AgentController::class, 'createCompany'])->name('agent-company-create');


Route::group(['middleware' => ['auth']], function () {

    Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
    // Route::get('/report', [LoginController::class, 'report'])->name('customer-report');
    // Route::get('/report', [LoginController::class, 'report'])->name('employee-report');

    Route::get('/bookings_subagent', [BookingController::class, 'bookings_subagent'])->name('subagent-bookings');
    Route::get('/bookings', [BookingController::class, 'index'])->name('agent-bookings');
    Route::get('/bookings-new', [BookingController::class, 'bookings_new'])->name('bookings-new');
    Route::get('/booking-new-details/{id}', [BookingController::class, 'newBookingDetail'])->name('newBookingDetail');
    Route::get('/access-queue', [BookingController::class, 'accessQueue'])->name('agent-bookings');
    Route::get('/booking-user/{id}', [BookingController::class, 'bookingDetail'])->name('bookingDetail');
    Route::get('/filter-booking', [BookingController::class, 'filter'])->name('filter.booking');
    Route::post('/save-booking', [BookingController::class, 'saveBooking'])->name('save-booking');
    Route::get('/edit-booking/{id}', [BookingController::class, 'editBooking'])->name('editBooking');

    Route::get('/edit-booking-new/{id}', [BookingController::class, 'editNewBooking'])->name('editNewBooking');

    Route::post('/update-booking', [BookingController::class, 'updateBooking'])->name('update-booking');

    Route::post('/save-newbooking', [BookingController::class, 'saveNewBooking'])->name('saveNewBooking');

    Route::post('/void-booking', [WebHomeController::class, 'voidBooking'])->name('voidBooking');

    
    Route::get('/download-invoice/{pnr}', [BookingController::class, 'downloadInvoice'])->name('downloadInvoice');
    Route::post('set-booking-customer', [BookingController::class, 'setBookingCustomer'])->name('setBookingCustomer');
    Route::post('set-booking-employee', [BookingController::class, 'setBookingEmployee'])->name('setBookingEmployee');
    Route::get('/travel', [WebHomeController::class, 'travel'])->name('travel');

    Route::get('/retrieve-ref/{id}', [BookingController::class, 'retrieveRef'])->name('retrieveRef');
    Route::post('/save-ref', [BookingController::class, 'saveRef']);

    Route::get('/invoices', [BookingController::class, 'invoiceIndex'])->name('invoices');
    Route::get('/invoices/{id}', [BookingController::class, 'invoiceDetails'])->name('invoiceDetails');
    Route::get('/invoices/delete/{id}', [BookingController::class, 'deleteInvoice'])->name('invoiceDelete');
    Route::post('/generate-invoice', [BookingController::class, 'generateInvoice'])->name('generate-invoice');
    Route::view('/branch/create', 'admin.content.branch.create')->name('branch-create');


    // Route::get('/flights', function () {
    // $url = 'https://sauravsadangi.info/imrantravel';
    // $response = Http::get($url);
    // $html = $response->body();

    // // Fix relative URLs (basic example)
    // $html = str_replace('href="/', 'href="' . $url . '/', $html);
    // $html = str_replace('src="/', 'src="' . $url . '/', $html);

    // return response($html)->header('Content-Type', 'text/html');
    // });

  
 

// Route::get('/flights/{any?}', function ($any = null) {
//     $baseUrl = 'https://sauravsadangi.info/imrantravel';
//     $targetUrl = rtrim($baseUrl, '/') . '/' . ltrim($any, '/');

//     try {
//         $response = Http::withOptions(['verify' => false])->get($targetUrl);

//         if ($response->failed()) {
//             abort(404);
//         }

//         $content = $response->body();

//         // Fix asset URLs (CSS, JS, images, etc.)
//         $content = str_replace(
//             ['href="/', 'src="/'],
//             ['href="' . $baseUrl . '/', 'src="' . $baseUrl . '/'],
//             $content
//         );

//           $content = preg_replace_callback(
//             '/<a\s+[^>]*href="([^"]+)"/i',
//             function ($matches) use ($baseUrl) {
//                 $href = $matches[1];

//                 // Only rewrite if the link starts with baseUrl
//                 if (strpos($href, $baseUrl) === 0) {
//                     $newHref = str_replace($baseUrl, url('/flights'), $href);
//                     return str_replace($href, $newHref, $matches[0]);
//                 }

//                 return $matches[0]; // leave unchanged
//             },
//             $content
//         );

//         return response($content)
//             ->header('Content-Type', $response->header('Content-Type'));

//     } catch (\Exception $e) {
//         abort(500, 'Error loading content: ' . $e->getMessage());
//     }
// })->where('any', '.*');


 
// Route::get('/imrantravel-proxy', function () {
//     $response = Http::get('http://sauravsadangi.info/imrantravel');
//     return response($response->body())->header('Content-Type', 'text/html');
// });



    Route::get('/flights', [WebHomeController::class, 'flights'])->name('flights');
    Route::get('/flight-search', [WebHomeController::class, 'flightSearch'])->name('flightSearch');
    Route::get('/flight-listing', [WebHomeController::class, 'flightListing'])->name('flightListing');
    Route::post('get-flight-list', [WebHomeController::class, 'flightList'])->name('get-flight-list');
    Route::get('/get-more-flights', [WebHomeController::class, 'getMoreFlights'])->name('getMoreFlights');
    Route::get('/flight-details', [WebHomeController::class, 'getFlightDetails'])->name('getFlightDetails');
    Route::get('/get-booking-banner', [WebHomeController::class, 'getBookingBanner'])->name('getBookingBanner');
    Route::get('/book-flight/{id}', [WebHomeController::class, 'flightBooking'])->name('flightBooking');
    Route::post('/book-flight', [WebHomeController::class, 'paxDetails'])->name('paxDetails');
    Route::post('/retrieve-pnr', [WebHomeController::class, 'retrievePnr'])->name('retrievePnr');

    //sabre flight

    Route::get('/flight-listing-sabre', [WebHomeController::class, 'flightListingSabre'])->name('flightListing');
    Route::post('get-flight-list-sabre', [WebHomeController::class, 'flightListSabre'])->name('get-flight-list-sabre');

    // Refunds
    Route::get('/refunds', [RefundController::class, 'index'])->name('refunds');
    Route::post('/process-refund', [RefundController::class, 'processRefund']);




    Route::get('/get-folder', [BookingController::class, 'getFolderAjax'])->name('getFolder');
    Route::group(['prefix' => 'bank'], function () {
        Route::get('/', [BankController::class, 'index'])->name('bank-index');
        Route::get('/create', [BankController::class, 'create'])->name('bank-create');
        Route::post('/store', [BankController::class, 'store'])->name('bank-store');
        Route::get('/edit/{id}', [BankController::class, 'edit'])->name('bank-edit');
        Route::post('/update', [BankController::class, 'update'])->name('bank-update');
        Route::post('/delete', [BankController::class, 'delete'])->name('bank-delete');
        Route::post('/change-status/{id}', [BankController::class, 'changeStatus'])->name('bank-changeStatus');
    });

    Route::group(['prefix' => 'company'], function () {

        Route::get('/index', [CompanyController::class, 'index'])->name('company-index');
        Route::get('/create', [CompanyController::class, 'create'])->name('company-create');
        Route::post('/store', [CompanyController::class, 'store'])->name('company-store');
        Route::get('/edit/{id}', [CompanyController::class, 'edit'])->name('company-edit');
        Route::post('/update', [CompanyController::class, 'update'])->name('company-update');
        Route::post('/delete', [CompanyController::class, 'destroy'])->name('company-delete');

    });

     Route::group(['prefix' => 'agency'], function () {

        Route::get('/index', [AgencyController::class, 'agency'])->name('agency');
        Route::get('/create', [AgencyController::class, 'createSubagent'])->name('agency-create');
        Route::post('/agency-step1', [AgencyController::class, 'createAgent'])->name('agency-step1');
        Route::post('/store', [AgencyController::class, 'createAgency'])->name('agency-store');
        Route::get('/edit/{id}', [AgencyController::class, 'editAgency'])->name('agency-edit');
        Route::post('/update', [AgencyController::class, 'updateAgency'])->name('agency-update');
        Route::post('/update-step-2', [AgencyController::class, 'updateSubagentCompany'])->name('agency-update-company');
        Route::post('/delete', [AgencyController::class, 'deleteAgency'])->name('agency-delete');
        Route::post('/change-subagent-status/{id}', [AgencyController::class, 'changeStatus'])->name('changeCityStatus');


     });

    Route::group(['prefix' => 'agent'], function () {
        //agent-paidcustomer
        Route::get('/paidcustomer', [SubAgentController::class, 'paidcustomer'])->name('agent-paidcustomer');
        Route::get('/unpaidcustomer', [SubAgentController::class, 'unpaidcustomer'])->name('agent-unpaidcustomer');
        Route::get('/subagents', [SubAgentController::class, 'subagents'])->name('agent-subagents');
        Route::get('/subagent/create', [SubAgentController::class, 'createSubagent'])->name('agent-subagent-create');
        Route::post('/sub-agent-step1', [SubAgentController::class, 'createAgent'])->name('agent-sub-agent-step1');
        Route::post('/subagent-store', [SubAgentController::class, 'createAgent'])->name('agent-subagent-store');

        //        Route::post('/subagent-store', [SubAgentController::class, 'createCompany'])->name('agent-subagent-store');
        Route::get('/subagent/edit/{id}', [SubAgentController::class, 'editSubagent'])->name('agent-subagent-edit');
        Route::post('/subagent/update', [SubAgentController::class, 'updateSubagent'])->name('agent-subagent-update');

     //Route::post('/subagent/update-step-1', [SubAgentController::class, 'updateSubagent'])->name('agent-subagent-update');
      //  Route::post('/subagent/update-step-2', [SubAgentController::class, 'updateSubagentCompany'])->name('agent-subagent-update-company');
        Route::post('/subagent/delete', [SubAgentController::class, 'deleteSubagent'])->name('agent-subagent-delete');
        Route::post('/change-subagent-status/{id}', [SubAgentController::class, 'changeStatus'])->name('changeCityStatus');
        Route::group(['prefix' => 'employee'], function () {
            Route::get('index', [EmployeeController::class, 'index'])->name('employee-index');
            Route::get('create', [EmployeeController::class, 'createEmployee'])->name('employee-create');
            Route::post('store', [EmployeeController::class, 'storeEmployee'])->name('employee-store');
            Route::get('edit/{id}', [EmployeeController::class, 'editEmployee'])->name('employee-edit');
            Route::post('update', [EmployeeController::class, 'updateEmployee'])->name('employee-update');
            Route::post('delete', [EmployeeController::class, 'deleteEmployee'])->name('employee-delete');
            Route::post('change-status/{id}', [EmployeeController::class, 'changeStatus'])->name('employee-changeStatus');
        });
    });

    Route::group(['prefix' => 'sub-agent'], function () {
        Route::get('/report', [SubAgentController::class, 'report'])->name('subagent-report');
        Route::get('/getReport', [SubAgentController::class, 'getReport'])->name('subagentGetReport');
    });

    Route::group(['prefix' => 'supplier'], function () {
        Route::get('/index', [SuppliersController::class, 'index'])->name('supplier-index');
        Route::get('/report', [SuppliersController::class, 'report'])->name('supplier-report');
        Route::post('/get-report-pdf', [SuppliersController::class, 'reportPdf'])->name('supplier-report-pdf');
        Route::get('/create', [SuppliersController::class, 'create'])->name('suppliers-create');
        Route::post('/store', [SuppliersController::class, 'store'])->name('suppliers-store');
        Route::get('/edit/{id}', [SuppliersController::class, 'edit'])->name('suppliers-edit');
        Route::post('/update', [SuppliersController::class, 'update'])->name('suppliers-update');
        Route::post('/delete', [SuppliersController::class, 'destroy'])->name('suppliers-delete');
        Route::post('/change-status/{id}', [SuppliersController::class, 'changeStatus'])->name('changeSupplierStatus');
        Route::get('/statement-report', [SuppliersController::class, 'getStatementReport'])->name('statementReport');
        Route::post('/statement-report', [SuppliersController::class, 'statementReport'])->name('getStatementReport');
        Route::post('/statement-report-pdf', [SuppliersController::class, 'statementReportPdf'])->name('getStatementReportPdf');
        Route::get('/outstanding-by-folder-balance', [SuppliersController::class, 'getOutstandingByFolderBalance'])->name('outstandingByFolderBalance');
        //Route::post('/outstanding-by-folder-balance', [SuppliersController::class, 'outstandingByFolderBalance'])->name('outstandingByFolderBalance');
        Route::post('/outstanding-by-folder-balance', [SuppliersController::class, 'postOutstandingByFolderBalance'])->name('postOutstandingByFolderBalance');
        
        Route::post('/outstanding-by-folder-balance-pdf', [SuppliersController::class, 'outstandingByFolderBalancePdf'])->name('outstandingByFolderBalancePdf');
    });
});


require __DIR__ . '/auth.php';
