<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

//
// Public Home
//
Route::get('/', function () {
    // If you prefer staff to land on admin when hitting "/",
    // uncomment the next two lines:
    // if (auth()->check() && auth()->user()->hasAnyRole(['ADMIN','FINANCE_REVIEWER','REGISTRAR'])) {
    //     return redirect()->route('admin.index');
    // }
    return view('home');
})->name('home');

//
// Authenticated area (students/applicants)
//
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        // Staff should not see the student dashboard—send them to Admin.
        if ($user && $user->hasAnyRole(['ADMIN','FINANCE_REVIEWER','REGISTRAR'])) {
            return redirect()->route('admin.index');
        }

        return view('dashboard'); // student/applicant dashboard
    })->name('dashboard');

    // Profile routes (since routes/profile.php is not present)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//
// Staff-only Admin area (also logged by our admin.log middleware)
//
Route::middleware(['auth', 'role:ADMIN|FINANCE_REVIEWER|REGISTRAR', 'admin.log'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', fn () => view('admin.dashboard'))->name('index');

        // Future admin CRUD routes...
        // Route::resource('courses', App\Http\Controllers\Admin\CourseController::class);
        // Route::resource('schedules', App\Http\Controllers\Admin\ScheduleController::class);
        // Route::resource('payments', App\Http\Controllers\Admin\PaymentController::class)->only(['index','show','update']);
        // Route::resource('users', App\Http\Controllers\Admin\UserController::class)->only(['index','show','update']);
    });

//
// Breeze auth routes (login/register/etc.)
//
require __DIR__.'/auth.php';
