<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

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
    return view('welcome');
});
Route::get('frm_add', [OperacionesController::class, 'frm_add']);
Route::post('/add',[OperacionesController::class,'add'])->name('add.store');

Route::get('/frm_restar',[OperacionesController::class,'frm_restar']);
Route::post('/restar',[OperacionesController::class,'restar'])->name('restar.store');

Route::get('/frm_multiply',[OperacionesController::class,'frm_multiply']);
Route::post('/multiply',[OperacionesController::class,'multiply'])->name('multiply.store');

Route::get('/frm_division',[OperacionesController::class,'frm_division']);
Route::post('/division',[OperacionesController::class,'division'])->name('division.store');

Route::get('/frm_quadratic',[OperacionesController::class,'frm_quadratic']);
Route::post('/quadratic',[OperacionesController::class,'quadratic'])->name('quadratic.store');

Route::get('/frm_areaTriangle',[OperacionesController::class,'frm_areaTriangle']);
Route::post('/areaTriangle',[OperacionesController::class,'areaTriangle'])->name('areaTriangle.store');

Route::get('/frm_areaCircle', [OperacionesController::class, 'frm_areaCircle']);
Route::post('/areaCircle', [OperacionesController::class, 'areaCircle'])->name('areaCircle.store');

Route::get('/frm_factorial', [OperacionesController::class, 'frm_factorial']);
Route::post('/factorial', [OperacionesController::class, 'factorial'])->name('factorial.store');

Route::get('/frm_prime', [OperacionesController::class, 'frm_prime']);
Route::post('/prime', [OperacionesController::class, 'prime'])->name('prime.store');

Route::get('/frm_friend', [OperacionesController::class, 'frm_friend']);
Route::post('/friend', [OperacionesController::class, 'friend'])->name('friend.store');
