<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
  return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:api'])->group(function () {
  // TRANSAKSI
  Route::apiResource('/transactions', TransactionController::class)->only(['index', 'store', 'show', 'destroy']);
  Route::post('/transactions/{id}', [TransactionController::class, 'update']);

  // EXPENSES
  Route::apiResource('/expenses', ExpenseController::class)->only(['index', 'store', 'show', 'destroy']);
  Route::post('/expenses/{id}', [ExpenseController::class, 'update']);

  // SALES
  Route::apiResource('/sales', SalesController::class)->only(['index', 'store', 'show', 'destroy']);
  Route::post('/sales/{id}', [SalesController::class, 'update']);

  // PRODUCTS
  Route::apiResource('/products', ProductController::class)->only(['index', 'store', 'show', 'destroy']);
  Route::post('/products/{id}', [ProductController::class, 'update']);

  Route::middleware(['role:admin'])->group(function () {
    //USER
    Route::apiResource('/users', UserController::class)->only(['store', 'destroy']);
  });
});

//LOGIN, REGISTER, LOGOUT
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

//USER
Route::apiResource('/users', UserController::class)->only(['index', 'show']);
