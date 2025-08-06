<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Utils\DownloadController;
use App\Http\Controllers\GeneratePaymentReceiptController;
use App\Http\Controllers\GeneratePlotPaymentReceiptController;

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

Route::get('/', function () {
    return redirect('/app');
});

    
Route::group([
    'middleware' => ['web', 'auth']
], function(){
    Route::get('/plot-payments/generate-receipt/{plotPayment}', GeneratePlotPaymentReceiptController::class)->name('plot-payments.generate-receipt');
    Route::get('/payments/generate-receipt/{payment}', GeneratePaymentReceiptController::class)->name('payments.generate-receipt');
    Route::get('download', DownloadController::class)->name('download');
});
