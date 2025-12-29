<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\Auth\SocialAuthController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback']);

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (Authenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'nocache'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [AssessmentController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Resume Upload
    |--------------------------------------------------------------------------
    */
    Route::get('/resume/upload', [ResumeController::class, 'showUpload'])
        ->name('resume.upload');

    Route::post('/resume/upload', [ResumeController::class, 'handleUpload'])
        ->name('resume.upload.post');

    /*
    |--------------------------------------------------------------------------
    | Assessment Results (NO eligibility restriction)
    |--------------------------------------------------------------------------
    */
    Route::get('/assessment/result/{result}', [AssessmentController::class, 'result'])
        ->name('assessment.result');

    Route::get(
        '/assessment/{assessment}/results',
        [AssessmentController::class, 'allResults']
    )->name('assessment.results.all');

    /*
    |--------------------------------------------------------------------------
    | Assessment Actions (Eligibility Required)
    |--------------------------------------------------------------------------
    */
    Route::middleware([\App\Http\Middleware\CheckAssessmentEligibility::class])->group(function () {

        // Assessment list (optional alias)
        Route::get('/assessment', [AssessmentController::class, 'index'])
            ->name('assessment.index');

        // Instructions page
        Route::get('/assessment/instructions/{assessment}', [AssessmentController::class, 'instructions'])
            ->name('assessment.instructions');

        // Assessment details (optional)
        Route::get('/assessment/{assessment}', [AssessmentController::class, 'show'])
            ->name('assessment.show');

        // Start assessment
        Route::get('/assessment/start/{assessment}', [AssessmentController::class, 'start'])
            ->name('assessment.start');

        // Submit assessment
        Route::post('/assessment/submit/{result}', [AssessmentController::class, 'submit'])
            ->name('assessment.submit');
    });
});
