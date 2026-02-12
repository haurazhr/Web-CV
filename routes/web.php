<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;
use App\Models\TechStack;
use App\Models\Home;
use App\Models\About;
use App\Models\Education;
use App\Models\Language;
use App\Models\ContactInfo;



use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\TechStackController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\ContactInfoController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
  return view('home', [
    'home'       => Home::first(),
    'about'      => About::first(),
    'educations' => Education::orderBy('order')->get(),
    'projects'   => Project::latest()->get(),
    'techs'      => TechStack::orderBy('order')->get(),
    'languages'  => Language::orderBy('order')->get(),
    'contacts' => \App\Models\ContactInfo::orderBy('order')->take(4)->get(),
  ]);
});




Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

Route::prefix('admin')->name('admin.')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:admin')->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // HOME
        Route::get('/home', [HomeController::class, 'index'])->name('home.index');
        Route::post('/home', [HomeController::class, 'update'])->name('home.update');

        // ABOUT
        Route::get('/about', [\App\Http\Controllers\Admin\AboutController::class, 'index'])
            ->name('about.index');
        Route::post('/about', [\App\Http\Controllers\Admin\AboutController::class, 'update'])
            ->name('about.update');

        // EDUCATION
        Route::resource('education', EducationController::class);

        // PROJECTS
        Route::resource('projects', ProjectController::class);

        // TECH
        Route::resource('tech', TechStackController::class)
            ->except(['show','edit','update']);

        // LANGUAGE
        Route::resource('language', LanguageController::class)
            ->only(['index','store','update','destroy']);

        // MESSAGES
        Route::resource('messages', MessageController::class)
            ->only(['index','show','destroy']);

        // CONTACT INFO
        Route::resource('contact-info', ContactInfoController::class)
            ->only(['index','create','store','destroy']);

        // LOGOUT
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

    });
});
