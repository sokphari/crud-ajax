<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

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
// })->name('show');
// Route::get('/form',function(){
//     return view('store');
// });



//Home crud ajax image in laravel 
//cliend view data
// Route::get('/view',[EmployeeController::class,'index'])->name('view.data');
//request
// Route::post('/employee',[EmployeeController::class,'store']);


Route::get('/view',[EmployeeController::class,'index'])->name('view.data');
Route::post('/employee',[EmployeeController::class,'store'])->name('employee.store');
Route::get('/fetch-employee',[EmployeeController::class,'fetchemployee']);