<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckTicketController;
use App\Http\Controllers\Admin\FilmController as AdminFilmController;
use App\Http\Controllers\Admin\SessionController as AdminSessionController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Auth\CustomAuthController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Фильмы
Route::get('/films/{id}', [FilmController::class, 'show'])->name('films.show');

// Сеансы
Route::get('/sessions/{id}', [SessionController::class, 'show'])->name('sessions.show');
Route::post('/sessions/{sessionId}/seats/{seatId}', [SessionController::class, 'selectSeat'])->name('sessions.select-seat');

// Проверка билетов (публичный роут)
Route::get('/tickets/check', [CheckTicketController::class, 'check'])->name('tickets.check');
Route::post('/tickets/check', [CheckTicketController::class, 'check']);

// Аутентификация - кастомные роуты
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [CustomAuthController::class, 'login']);
    Route::get('/register', [CustomAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [CustomAuthController::class, 'register']);
});

// Выход
Route::post('/logout', [CustomAuthController::class, 'logout'])->name('logout');

// Защищенные роуты (для всех авторизованных пользователей)
Route::middleware(['auth'])->group(function () {
    // Профиль пользователя
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::get('/tickets', [ProfileController::class, 'tickets'])->name('profile.tickets');
        Route::get('/bookings', [ProfileController::class, 'bookings'])->name('profile.bookings');
    });
    
    // Билеты
    Route::get('/tickets/{id}/download', [TicketController::class, 'downloadPdf'])->name('tickets.download-pdf');
    
    // Бронирования
    Route::post('/bookings/{id}/confirm', [BookingController::class, 'confirmPayment'])->name('bookings.confirm');
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancelBooking'])->name('bookings.cancel');
    
    // Админ-панель
    Route::prefix('admin')->name('admin.')->group(function () {
        // Фильмы
        Route::get('/films', [AdminFilmController::class, 'index'])->name('films.index');
        Route::get('/films/create', [AdminFilmController::class, 'create'])->name('films.create');
        Route::post('/films', [AdminFilmController::class, 'store'])->name('films.store');
        Route::get('/films/{id}/edit', [AdminFilmController::class, 'edit'])->name('films.edit');
        Route::put('/films/{id}', [AdminFilmController::class, 'update'])->name('films.update');
        Route::delete('/films/{id}', [AdminFilmController::class, 'destroy'])->name('films.destroy');
        
        // Сеансы
        Route::get('/sessions', [AdminSessionController::class, 'index'])->name('sessions.index');
        Route::get('/sessions/create', [AdminSessionController::class, 'create'])->name('sessions.create');
        Route::post('/sessions', [AdminSessionController::class, 'store'])->name('sessions.store');
        Route::get('/sessions/{id}/edit', [AdminSessionController::class, 'edit'])->name('sessions.edit');
        Route::put('/sessions/{id}', [AdminSessionController::class, 'update'])->name('sessions.update');
        Route::delete('/sessions/{id}', [AdminSessionController::class, 'destroy'])->name('sessions.destroy');
        
        // Билеты (админ)
        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{id}', [AdminTicketController::class, 'show'])->name('tickets.show');
        
        // Бронирования (админ)
        Route::get('/bookings', [AdminTicketController::class, 'bookings'])->name('bookings.index');
    });
});

// Отладочные роуты
Route::get('/debug/session', function() {
    dd([
        'session_id' => session()->getId(),
        'auth_user' => auth()->user(),
        'all_session' => session()->all(),
        'session_driver' => config('session.driver'),
    ]);
})->middleware('auth');