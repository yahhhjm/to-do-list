<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TodayController;
use App\Http\Controllers\UpcomingController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\CompletedController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeleteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TemplatesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// // Register route
// Route::get('/', [AuthController::class, 'register'])->name('welcome');
// Route::post('/register', [AuthController::class, 'store'])->name('register');

// // Login route
// Route::post('/login', [AuthController::class, 'login'])->name('login');

// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');



// // Route::get('/dashboard', function () {
// //     return 'Welcome to Dashboard!';
// // })->middleware('auth')->name('dashboard');

// // Logout route
// Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');



// Route::get('/dashboard', function () {
//     return view('dashboard'); })->name('dashboard');

// Route::get('/task', function () {
//     return view('task'); })->name('task');


//     Route::get('/today', function () {
//         return view('today'); })->name('today');


// Public routes
Route::get('/', [AuthController::class, 'register'])->name('welcome');
Route::post('/register', [AuthController::class, 'store'])->name('register.submit');


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Protected routes
Route::middleware('auth')->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');
    // Route::get('/profile', [ProfileController::class, 'showProfile'])->name('edit_user');
    // Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/dashboard', [DashboardController::class, 'showDashboard'])->name('dashboard.show');

    Route::get('/task', [TaskController::class, 'showTask'])->name('task.show');
    Route::post('/task', [TaskController::class, 'store'])->name('task.store');
    Route::put('/task/{id}', [TaskController::class, 'update'])->name('task.update');
    Route::delete('/task/{id}', [TaskController::class, 'destroy'])->name('task.destroy');


// In web.php
Route::post('/task/{task_id}/toggle-completion', [TaskController::class, 'toggleCompletion01'])->name('task.toggleCompletion');







    // Route::get('/today', function () {
    //     return view('today');
    // })->name('today');

    Route::get('/today', [TodayController::class, 'showToday'])->name('today.show');
    Route::get('/upcoming', [UpcomingController::class, 'showUpcoming'])->name('upcoming.show');
    Route::get('/filter', [FilterController::class, 'showFilter'])->name('filter.show');
    Route::get('/completed', [CompletedController::class, 'showCompleted'])->name('Completed.show');
    Route::get('/team', [TeamController::class, 'showTeam'])->name('team.show');
    Route::get('/templates', [TemplatesController::class, 'showTemplates'])->name('templates.show');





    // Logout route
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});




// ----------------------------------------------------------------------------------------------------

    //testing ui

    Route::get('/test2', function () {
        return view('test/test2'); })->name('test2');

        Route::get('/test3', function () {
            return view('test/test3'); })->name('test3');


            Route::get('/test4', function () {
                return view('test/test4'); })->name('test4');


                Route::get('/test5', function () {
                    return view('test/test5'); })->name('test5');






                    Route::middleware('auth')->group(function () {
                        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
                        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
                        Route::put('/account/password', [DeleteController::class, 'updatePassword'])->name('account.update-password');
                        Route::put('/notifications', [NotificationController::class, 'update'])->name('notifications.update');
                        Route::delete('/account', [DeleteController::class, 'destroy'])->name('account.delete');
                    });




