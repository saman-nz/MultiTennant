<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
use App\Http\Controllers\OnboardingController;

Route::prefix('onboarding')->group(function () {
    Route::get('step1', [OnboardingController::class, 'step1'])->name('onboarding.step1');
    Route::post('step1', [OnboardingController::class, 'storeStep1']);

    Route::get('step2', [OnboardingController::class, 'step2'])->name('onboarding.step2');
    Route::post('step2', [OnboardingController::class, 'storeStep2']);

    Route::get('step3', [OnboardingController::class, 'step3'])->name('onboarding.step3');
    Route::post('step3', [OnboardingController::class, 'storeStep3']);

    Route::get('step4', [OnboardingController::class, 'step4'])->name('onboarding.step4');
    Route::post('step4', [OnboardingController::class, 'storeStep4']);

    Route::get('step5', [OnboardingController::class, 'step5'])->name('onboarding.step5');
    Route::post('step5', [OnboardingController::class, 'storeStep5']);
});

require __DIR__.'/auth.php';
