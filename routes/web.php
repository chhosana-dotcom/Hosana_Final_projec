<?php

use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\ItemController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\IssuanceController;
use App\Http\Controllers\RequisitionController;
use App\Http\Controllers\AcknowledgmentController;
use App\Http\Controllers\DispenseController;
use App\Http\Controllers\ItemReturnController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\PharmacistController;
use App\Http\Controllers\PatientController;

Route::get('/', function () {
    return view('welcome');
});

// Full CRUD Routes
Route::resource('items', ItemController::class);
Route::resource('staff', StaffController::class);
Route::resource('requisitions', RequisitionController::class);
Route::resource('pharmacists', PharmacistController::class);
Route::resource('prescriptions', PrescriptionController::class);
Route::resource('patients', PatientController::class);

// Read-only Routes - Index and Show only
Route::resource('issuances', IssuanceController::class)->only(['index', 'show']);
Route::resource('acknowledgments', AcknowledgmentController::class)->only(['index', 'show']);
Route::resource('dispenses', DispenseController::class)->only(['index', 'show']);
Route::resource('returns', ItemReturnController::class)->only(['index', 'show']);
Route::resource('stock-adjustments', StockAdjustmentController::class)->only(['index', 'show']);
