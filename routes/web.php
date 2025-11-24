<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ThuocController;
use App\Http\Controllers\TheseController;
use App\Http\Controllers\OtoController;
use App\Http\Controllers\ReportController;
use App\Models\Thuoc;


use App\Models\Student;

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
    return view('welcome');
});
Route::resource('students', StudentController::class);
Route::resource('thuoc', ThuocController::class);
Route::resource('theses', TheseController::class);
Route::resource('oto', OtoController::class);
Route::resource('reports', ReportController::class);