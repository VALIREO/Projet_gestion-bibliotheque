<?php

use App\Http\Controllers\AutheController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Affichage du formulaire de login
Route::get('/login', [AutheController::class, 'login'])->name('login');

// Affichage du formulaire de register
Route::get('/register', function () {
    return view('auth.register');
})->name('register');
// Soumission du formulaire d'inscription
Route::post('/register', [AutheController::class, 'register'])->name('register.submit');


// Soumission du formulaire de login
Route::post('/login', [AutheController::class, 'toLogin'])->name('login.submit');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashbord');
})->middleware('auth')->name('dashboard');

// Déconnexion
Route::delete('/logout', [AutheController::class, 'logout'])->name('logout');

Route::get("/Ajouter",function(){
    return view("leslivres");
});

// Route::get("/cc",function(){
//     return view("dashbord");
// })->middleware("auth");

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile/update/{id}', [ProfileController::class, 'update'])->name('profile.update');
});