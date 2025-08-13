<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Barryvdh\DomPDF\Facade\Pdf;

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


// Routes login for admin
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

    // Delete user route (custom for admin)
    Route::delete('/deleteuser/{id}', [UserController::class, 'destroyUser'])->name('destroy.user');

    // User management routes

    // Route::get('/users',[UserController::class, 'index'])->name('users.index');

    
    Route::get('/edit_user', [UserController::class, 'edit'])->name('edit.users');
    Route::post('/edit_user', [UserController::class, 'update'])->name('update.user');





    Route::patch('/users/{id}/permissions', [UserController::class, 'updatePermissions'])->name('users.updatePermissions');
    Route::put('/update-permissions/{id}', [UserController::class, 'updatePermissions'])->name('update.permissions');
    Route::put('/permissions/update', [UserController::class, 'bulkUpdatePermissions'])->name('bulk.update.permissions');
});

Route::get('/createuser', [UserController::class,'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::resource('users', UserController::class);
Route::get('/addnewcarduser', [CardController::class, 'createForUser'])->name('cards.create.for.user');
Route::post('/addnewcarduser', [CardController::class, 'storeForUser'])->name('cards.store.for.user');
Route::get('/users/{id}/pdf', [UserController::class, 'downloadPDF'])->name('users.downloadPDF');
Route::get('/download-pdf', function () {
    $data = ['title' => 'Hello World', 'content' => 'This is a test PDF'];
    $pdf = Pdf::loadView('pdf_template', $data);
    return $pdf->download('test.pdf');
});
Route::get('/cards/{id}/download-pdf', [CardController::class, 'downloadCardPdf'])->name('cards.downloadPdf');Route::get('user',[UserController::class,'myCards'])->name('user');
Route::post('/cards/{id}/toggle-status', [CardController::class, 'toggleCardStatus'])->name('cards.toggleStatus');
Route::get('/scan-card/{id}', [CardController::class, 'scan'])->name('card.scan');
Route::get('/card/{id}/scan', [App\Http\Controllers\CardController::class, 'scan'])->name('card.scan');