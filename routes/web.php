<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->is_admin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('resume.upload');
});

// Login page
Route::get('/login', function () {
    return view('login');
})->name('login');

// Social login
Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback']);

// Logout
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'nocache'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware('is_admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/users', [AdminController::class, 'users'])
                ->name('users');

            Route::post('/users/{user}/toggle-access', [AdminController::class, 'toggleUserAccess'])
                ->name('users.toggle');

            Route::get('/users/invite', [AdminController::class, 'showInviteForm'])
                ->name('users.invite.form');

            Route::post('/users/invite', [AdminController::class, 'storeInvite'])
                ->name('users.invite.store');

            Route::get('/users/report/pdf', [AdminController::class, 'downloadUsersReport'])
                ->name('users.report');

            Route::get('/users/{user}/results', [AdminController::class, 'userResults'])
                ->name('user.results');

            // Assessments
            Route::get('/assessments', [AdminController::class, 'assessments'])
                ->name('assessments');

            Route::get('/assessments/create', [AdminController::class, 'createAssessment'])
                ->name('assessments.create');

            Route::post('/assessments', [AdminController::class, 'storeAssessment'])
                ->name('assessments.store');

            Route::get('/assessments/{assessment}/edit', [AdminController::class, 'editAssessment'])
                ->name('assessments.edit');

            Route::post('/assessments/{assessment}/update', [AdminController::class, 'updateAssessment'])
                ->name('assessments.update');

            // Questions
            Route::get('/assessments/{assessment}/questions', [AdminController::class, 'questions'])
                ->name('questions');

            Route::get('/assessments/{assessment}/questions/create', [AdminController::class, 'createQuestion'])
                ->name('questions.create');

            Route::post('/assessments/{assessment}/questions', [AdminController::class, 'storeQuestion'])
                ->name('questions.store');

            Route::post(
                '/assessments/{assessment}/questions/bulk',
                [AdminController::class, 'bulkUploadQuestions']
            )->name('questions.bulk');

            Route::get('/questions/{question}/edit', [AdminController::class, 'editQuestion'])
                ->name('questions.edit');

            Route::post('/questions/{question}/update', [AdminController::class, 'updateQuestion'])
                ->name('questions.update');

            // Admin result view (separate path)
            Route::get('/assessment/result/{result}', [AdminController::class, 'viewAssessmentResult'])
                ->name('assessments.result');
        });

    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [AssessmentController::class, 'dashboard'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | RESUME UPLOAD
    |--------------------------------------------------------------------------
    */
    Route::get('/resume/upload', [ResumeController::class, 'showUpload'])
        ->name('resume.upload');

    Route::post('/resume/upload', [ResumeController::class, 'handleUpload'])
        ->name('resume.upload.post');

    /*
    |--------------------------------------------------------------------------
    | USER RESULT VIEW
    |--------------------------------------------------------------------------
    */
    Route::get('/assessment/result/{result}', [AssessmentController::class, 'result'])
        ->name('assessment.result');
    Route::post('/assessment/violation', [AssessmentController::class, 'recordViolation'])
        ->name('assessment.violation');


    Route::get(
        '/assessment/result/{result}/download',
        [AssessmentController::class, 'downloadResult']
    )->name('assessment.result.download');

    Route::get('/assessment/{assessment}/results', [AssessmentController::class, 'allResults'])
        ->name('assessment.results.all');

    /*
    |--------------------------------------------------------------------------
    | SAVE ANSWER (AJAX)
    |--------------------------------------------------------------------------
    */
    Route::post('/assessment/save-answer', [AssessmentController::class, 'saveAnswer'])
        ->name('assessment.saveAnswer');

    /*
    |--------------------------------------------------------------------------
    | ASSESSMENT ROUTES (INVITED + RESUME PASSED)
    |--------------------------------------------------------------------------
    */
    Route::middleware('allowed_user')->group(function () {

        Route::get('/assessment', [AssessmentController::class, 'index'])
            ->name('assessment.index');

        Route::get('/assessment/instructions/{assessment}', [AssessmentController::class, 'instructions'])
            ->name('assessment.instructions');

        Route::get('/assessment/{assessment}', [AssessmentController::class, 'show'])
            ->name('assessment.show');

        Route::get('/assessment/start/{assessment}', [AssessmentController::class, 'start'])
            ->name('assessment.start');

        Route::post('/assessment/submit/{result}', [AssessmentController::class, 'submit'])
            ->name('assessment.submit');
    });
});
