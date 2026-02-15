<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EducationController;
use App\Http\Controllers\Dashboard\ExperienceController;
use App\Http\Controllers\Dashboard\LanguageController;
use App\Http\Controllers\Dashboard\MessageController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\SkillController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::name('front.')->group(function () {
    Route::get('index', [MainController::class, 'index'])->name('index');
    Route::get('resume', [MainController::class, 'resume'])->name('resume');
    Route::get('projects', [MainController::class, 'projects'])->name('projects');
    Route::get('contact', [MainController::class, 'contact'])->name('contact');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::resource('skills', SkillController::class);
        Route::resource('experiences', ExperienceController::class);
        Route::resource('educations', EducationController::class);
        Route::resource('languages', LanguageController::class);
        Route::resource('messages', MessageController::class);

        Route::get('messages', [DashboardController::class, 'messages'])->name('messages');
        Route::delete('deleted_message/{message}', [DashboardController::class, 'deleted_message'])->name('deleted_message');
        Route::get('notifications', [DashboardController::class, 'notifications'])->name('notifications');
        Route::get('notifications/{id}/read', function ($id) {

            $notification = Auth::user()

                ->unreadNotifications
                ->findOrFail($id);

            $notification->markAsRead();

            return back();
        })->name('notifications.read')->middleware('auth');

        Route::delete('deleted_notification/{notification}', [DashboardController::class, 'deleted_notification'])->name('deleted_notification');

        Route::get('settings', [DashboardController::class, 'settings'])->name('settings');
        Route::put('settings', [DashboardController::class, 'settings_update']);
    });
});

require __DIR__ . '/auth.php';
