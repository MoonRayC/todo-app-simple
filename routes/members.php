<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/members/add/{team}', [MemberController::class, 'add'])
        ->name('members.add');

    Route::delete('members/{team}/remove/{user}', [MemberController::class, 'remove'])
        ->name('members.remove');

    Route::post('/members/{team}/leave', [MemberController::class, 'leave'])
        ->name('members.leave');

    Route::post('/members/{team}/check', [MemberController::class, 'check'])
        ->name('members.check');

    Route::post('/members/{team}/change-role', [MemberController::class, 'changeRole'])
        ->name('members.changeRole');

    Route::patch('/members/{team}/toggle-visibility/{user}', [MemberController::class, 'toggleVisibility'])
        ->name('members.toggleVisibility');
});
