<?php

use App\Http\Controllers\Apps\System\OnboardingController;

Route::middleware(['auth', 'tenant'])->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('/onboarding/{step}', [OnboardingController::class, 'step'])->whereNumber('step')->name('onboarding.step');
});
