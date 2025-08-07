<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CardController;
use App\Http\Controllers\AuthController;




// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Route::get('/register',[AuthController::class, 'showRegisterForm'])->name('register');
// Route::post('/register', [AuthController::class, 'register'])->name('register.submit');


// Route::post('/logout', function () {
//     Auth::logout();
//     return redirect('/login');
// })->name('logout');



// Route::middleware(['auth'])->group(function () {

//     Route::get('/cards', [CardController::class, 'index'])->name('cards');
//     Route::get('/user', [CardController::class, 'user'])->name('user');

//     Route::get('/edit/{id}', [CardController::class, 'edit']);
//     Route::post('/edit/{id}', [CardController::class, 'update']);
//     Route::delete('/delete/{id}', [CardController::class, 'destroy']);
//     Route::get('/addnewcard', [CardController::class, 'create']);
//     Route::post('/addnewcard', [CardController::class, 'store']);

// });
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register',[AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');


// Routes login for authenticated users
Route::middleware(['auth'])->group(function () {
    Route::get('/user', [CardController::class, 'user'])->name('user');
});


// Routes login for 
Route::middleware(['auth'])->group(function () {
    
     Route::get('/cards', function () {
        if (Auth::user()->permission_id != 1) {
            abort(403, 'Unauthorized Access');
        }

        return app(CardController::class)->index();
    })->name('cards');


    Route::get('/edit/{id}', [CardController::class, 'edit']);
    Route::post('/edit/{id}', [CardController::class, 'update']);
    Route::delete('/delete/{id}', [CardController::class, 'destroy']);
    Route::get('/addnewcard', [CardController::class, 'create']);
    Route::post('/addnewcard', [CardController::class, 'store'])->name('cards.store');

});
