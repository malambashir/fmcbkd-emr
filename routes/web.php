<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ClinicalEncounterController;
use App\Http\Controllers\ClinicalVitalSignController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientPortal\Auth\PatientPortalLoginController;
use App\Http\Controllers\PatientPortal\PatientPortalDashboardController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\StaffActivationController;




// Public homepage
Route::get('/', function () {
    return redirect()->route('login');
});

// Staff Account Activation
// Accessible before or after another staff account signs in.
// Access is controlled by the secure, single-use activation token.
Route::get('/activate-staff/{user}/{token}', [
    StaffActivationController::class,
    'show'
])->middleware('throttle:6,1')->name('staff.activation.show');

Route::post('/activate-staff', [
    StaffActivationController::class,
    'activate'
])->middleware('throttle:6,1')->name('staff.activation.store');

// Authenticated dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated application routes
Route::middleware(['auth', 'verified'])->group(function () {

Route::get('/appointments', [AppointmentController::class, 'index'])
    ->name('appointments.index');

    Route::get('/appointments/create', [AppointmentController::class, 'create'])
    ->name('appointments.create');

Route::post('/appointments', [AppointmentController::class, 'store'])
    ->name('appointments.store');

    // Appointment confirmation and cancellation
Route::post('/appointments/{appointment}/confirm', [
    AppointmentController::class,
    'confirm'
])->name('appointments.confirm');

Route::post('/appointments/{appointment}/cancel', [
    AppointmentController::class,
    'cancel'
])->name('appointments.cancel');
    // ==========================================
    // STAFF MANAGEMENT
    // ==========================================

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/staff', [StaffController::class, 'index'])
            ->name('staff.index');

        Route::get('/staff/create', [StaffController::class, 'create'])
            ->name('staff.create');

        Route::post('/staff', [StaffController::class, 'store'])
            ->name('staff.store');

        Route::patch('/staff/{user}/approve', [StaffController::class, 'approve'])
            ->whereNumber('user')
            ->name('staff.approve');

        Route::patch('/staff/{user}/reject', [StaffController::class, 'reject'])
            ->whereNumber('user')
            ->name('staff.reject');

        Route::post('/staff/{user}/resend-invitation', [StaffController::class, 'resendInvitation'])
            ->whereNumber('user')
            ->name('staff.resend-invitation');

        Route::get('/staff/{user}/edit', [StaffController::class, 'edit'])
            ->whereNumber('user')
            ->name('staff.edit');

        Route::put('/staff/{user}', [StaffController::class, 'update'])
            ->whereNumber('user')
            ->name('staff.update');

        Route::post('/staff/{user}/send-password-reset', [
            StaffController::class,
            'sendPasswordResetLink'
])
            ->whereNumber('user')
           ->name('staff.send-password-reset');
    });


    // ==========================================
    // PATIENT MANAGEMENT
    // ==========================================

    Route::prefix('patients')->name('patients.')->group(function () {

        Route::get('/', [PatientController::class, 'index'])
            ->name('index');

        Route::get('/create', [PatientController::class, 'create'])
            ->name('create');

        Route::post('/check-duplicate', [PatientController::class, 'checkDuplicate'])
            ->name('check-duplicate');

        Route::post('/duplicate-existing/{patient}', [PatientController::class, 'selectExistingPatient'])
            ->whereNumber('patient')
            ->name('duplicate-existing');

        Route::get('/duplicate-reviews', [PatientController::class, 'duplicateReviews'])
            ->name('duplicate-reviews.index');

        Route::get('/duplicate-reviews/{review}', [PatientController::class, 'showDuplicateReview'])
            ->whereNumber('review')
            ->name('duplicate-reviews.show');

        Route::post(
            '/duplicate-reviews/{review}/select-existing/{patient}',
            [PatientController::class, 'selectExistingPatientForReview']
)
            ->whereNumber('review')
            ->whereNumber('patient')
            ->name('duplicate-reviews.select-existing');

        Route::patch('/duplicate-reviews/{review}/approve', [PatientController::class, 'approveDuplicate'])
            ->whereNumber('review')
            ->name('duplicate-reviews.approve');

        Route::patch('/duplicate-reviews/{review}/reject', [PatientController::class, 'rejectDuplicate'])
            ->whereNumber('review')
            ->name('duplicate-reviews.reject');

        Route::post('/', [PatientController::class, 'store'])
            ->name('store');

        Route::get('/{patient}', [PatientController::class, 'show'])
            ->whereNumber('patient')
            ->name('show');

        Route::get('/{patient}/edit', [PatientController::class, 'edit'])
            ->whereNumber('patient')
            ->name('edit');

        Route::put('/{patient}', [PatientController::class, 'update'])
            ->whereNumber('patient')
            ->name('update');

            Route::post(
    '/duplicate-reviews/{review}/select-existing/{patient}',
    [PatientController::class, 'selectExistingPatientForReview']
)
    ->whereNumber('review')
    ->whereNumber('patient')
    ->name('duplicate-reviews.select-existing');

    Route::post(
    '/duplicate-reviews/{review}/select-existing/{patient}',
    [PatientController::class, 'selectExistingPatientForReview']
)
    ->whereNumber('review')
    ->whereNumber('patient')
    ->name('duplicate-reviews.select-existing');
    });

    // ==========================================
    // CLINICAL MANAGEMENT
    // ==========================================

    
Route::prefix('clinical/encounters')
    ->name('clinical.encounters.')
    ->controller(ClinicalEncounterController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');

        // Automatically create a consultation draft.
        Route::post('/draft', 'createDraft')->name('draft');

        // Automatically save consultation changes.
        Route::patch('/{encounter}/autosave', 'autosaveDraft')
            ->whereNumber('encounter')
            ->name('autosave');

        Route::patch('/{encounter}/assessment-autosave', 'autosaveAssessment')
            ->whereNumber('encounter')
            ->name('assessment-autosave');

        Route::post('/', 'store')->name('store');

        Route::patch('/{encounter}/complete', 'complete')
            ->whereNumber('encounter')
            ->name('complete');

        Route::get('/{encounter}', 'show')
            ->whereNumber('encounter')
            ->name('show');
    });


    // ==========================================
// CLINICAL VITAL SIGNS
// ==========================================

Route::prefix('clinical/encounters/{encounter}/vitals')
    ->name('clinical.vitals.')
    ->controller(ClinicalVitalSignController::class)
    ->whereNumber('encounter')
    ->group(function () {

        // Display vital signs form
        Route::get('/create', 'create')
            ->name('create');

        // Save vital signs
        Route::post('/', 'store')
            ->name('store');
    });
    // ==========================================
    // USER PROFILE
    // ==========================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});
// ==========================================
// PATIENT PORTAL AUTHENTICATION
// ==========================================

Route::prefix('patient-portal')->name('patient-portal.')->group(function () {

    // Patient login page
    Route::middleware('guest:patient')->group(function () {

        Route::get('/login', [PatientPortalLoginController::class, 'create'])
            ->name('login');

        Route::post('/login', [PatientPortalLoginController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('login.store');
    });

    // Patient logout
    Route::post('/logout', [PatientPortalLoginController::class, 'destroy'])
        ->middleware('auth:patient')
        ->name('logout');
});
// Patient dashboard - authenticated patients only
Route::get('/patient-portal/dashboard', [
    PatientPortalDashboardController::class,
    'index'
])
    ->middleware('auth:patient')
    ->name('patient-portal.dashboard');

    // Load staff authentication routes
require __DIR__.'/auth.php';