<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [DashboardController::class, 'index']);
Route::post('/submit',[DashboardController::class,'flat_cost_fun']);

Route::get('/contact', [DashboardController::class, 'show_data']);

Route::get('/details/{id}', [DashboardController::class, 'show_details_fun']);

Route::get('/details/{id}/pdf', [DashboardController::class, 'viewPdf'])->name('details.pdf');