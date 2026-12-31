<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DailySpendController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\InsightChatController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecurringController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;



// Route::post("/register", [AuthController::class, 'register'])->middleware('throttle:register');
Route::post("/login", [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/register/request-otp', [AuthController::class, 'requestOtp'])->middleware('throttle:register');
Route::post('/register/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:otp');

Route::post('/forgot-password', [PasswordResetController::class, 'forgot'])->middleware('throttle:password-reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:password-reset');

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::post('/terms/accept', [TermsController::class, 'accept']);
    Route::post('/terms/withdraw', [TermsController::class, 'withdraw']);
    Route::post('/logout',  [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});

Route::middleware(['auth:sanctum', 'terms', 'throttle:api'])->group(function () {
    Route::apiResource("/accounts", AccountController::class);
    Route::apiResource("/categories", CategoryController::class);
    Route::apiResource("/transactions", TransactionController::class);
    Route::get("/dashboard", [DashboardController::class, 'index']);
    Route::get("/dailyVelocity", [DashboardController::class, 'dailySpendVelocity']);
    Route::get("/categoryPercentage", [DashboardController::class, 'categoryWisePercentage']);
    Route::post('/feedback', [FeedbackController::class, 'store']);
    Route::apiResource("/budgets", BudgetController::class);

    Route::get("/dailyspend", [DailySpendController::class, 'index']);
    Route::get("/daily-summary", [DailySpendController::class, 'summary']);
    Route::apiResource("/recurring", RecurringController::class)->parameters(['recurring' => "recurringTemplate"]);
    Route::get("/recurring-due", [RecurringController::class, 'due']);
    Route::post("/recurring/{recurringTemplate}/confirm", [RecurringController::class, 'confirm']);
    Route::post("/recurring/{recurringTemplate}/skip", [RecurringController::class, 'skip']);
    Route::get("/reports", [ReportController::class, 'index']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    Route::get('/export/transactions', [ExportController::class, 'transactions']);
    Route::get('/insights', [InsightController::class, 'index']);
    Route::post('/insights/chat', [InsightChatController::class, 'chats']);

    Route::apiResource('/transfers', TransferController::class);
});
