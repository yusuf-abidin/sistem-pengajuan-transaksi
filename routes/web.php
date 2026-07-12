<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::middleware(['role:finance'])->group(function (){
        Route::get('/transaction-submission/waiting-payment', [\App\Http\Controllers\ApprovalController::class, 'waitingPayment'])->name('transaction-submission.waiting-payment');
        Route::get('/waiting-payment/{submission}/review', [\App\Http\Controllers\ApprovalController::class, 'reviewToPayment'])->name('transaction-submission.review-to-payment');
        Route::get('/budgets', [\App\Http\Controllers\BudgetController::class, 'index'])->name('budgets.index');
        Route::post('/transaction-submission/{submission}/pay', [\App\Http\Controllers\ApprovalController::class, 'pay'])->name('transaction-submission.pay');
        Route::post('/transaction-submission/{submission}/reject-payment', [\App\Http\Controllers\ApprovalController::class, 'rejectPayment'])->name('transaction-submission.reject-payment');
    });

    Route::middleware(['role:staff'])->group(function () {
        Route::get('/transaction-submission', [\App\Http\Controllers\SubmissionController::class, 'create'])->name('transaction-submission.create');
        Route::post('/transaction-submission', [\App\Http\Controllers\SubmissionController::class, 'store'])->name('transaction-submission.store');
        Route::get('/transaction-submission/history', [\App\Http\Controllers\SubmissionController::class, 'history'])->name('transaction-submission.history');
        Route::get('/transaction-submission/{submission}', [\App\Http\Controllers\SubmissionController::class, 'show'])->name('transaction-submission.show');
        Route::get('/transaction-submission/{submission}/edit', [\App\Http\Controllers\SubmissionController::class, 'edit'])->name('transaction-submission.edit');
        Route::put('/transaction-submission/{submission}', [\App\Http\Controllers\SubmissionController::class, 'update'])->name('transaction-submission.update');
    });



    Route::middleware(['role:supervisor,manager,direktur'])->group(function (){
        Route::get('/approvals', [\App\Http\Controllers\ApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/approvals/{submission}/review', [\App\Http\Controllers\ApprovalController::class, 'review'])->name('approvals.review');
        Route::post('/approvals/{submission}/approve', [\App\Http\Controllers\ApprovalController::class, 'approve'])->name('approvals.approve');
    });

});

Auth::routes();
