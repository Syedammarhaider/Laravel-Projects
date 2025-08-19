<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Public routes
Route::get('/login', [UserController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [UserController::class, 'loginuser'])->name('login.post')->middleware('guest');
Route::post('/loginuser', [UserController::class, 'loginuser'])->name('loginuser')->middleware('guest');
Route::get('/register', [UserController::class, 'register'])->name('register')->middleware('guest');
Route::post('/registeruser', [UserController::class, 'registeruser'])->name('registeruser')->middleware('guest');
Route::post('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');


// Protected routes
Route::middleware('auth')->group(function (){
    Route::get('/', function () {
        return redirect()->route('app'); // ✅ redirect instead of calling a missing controller method
    });

    Route::get('/app', [UserController::class, 'app'])->name('app');
    Route::get('/cards', [UserController::class, 'cards'])->name('cards');
    Route::get('/inputwave', [UserController::class, 'inputwave'])->name('inputwave');
    Route::get('/hover', [UserController::class, 'hover'])->name('hover');
    Route::get('/navi', [UserController::class, 'navi'])->name('navi');
    Route::get('/scroll', [UserController::class, 'scroll'])->name('scroll');
    Route::get('/alarm', [UserController::class, 'alarm'])->name('alarm');
    Route::get('/live', [UserController::class, 'live'])->name('live');
    Route::get('/movie', [UserController::class, 'movie'])->name('movie');
    Route::get('/whatsapp', [UserController::class, 'whatsapp'])->name('whatsapp');
});
