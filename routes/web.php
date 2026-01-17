<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $courses = \App\Models\Course::where('is_active', true)->take(2)->get();
    return view('welcome', compact('courses'));
})->name('welcome');

Route::get('/dashboard', function () {
    $enrollments = auth()->user()->enrollments()->with('course')->get();
    return view('lms.dashboard', compact('enrollments'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/catalogo', function () {
    $courses = \App\Models\Course::where('is_active', true)->get();
    return view('courses.catalog', compact('courses'));
})->name('courses.catalog');

// Payment & Checkout
Route::get('/checkout/{id}', [App\Http\Controllers\PaymentController::class, 'checkout'])->name('checkout');
Route::post('/payment/process', [App\Http\Controllers\PaymentController::class, 'processPayment'])->name('payment.process');
Route::get('/payment/success', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failure', function () {
    return "Pago fallido";
})->name('payment.failure');
Route::get('/payment/pending', function () {
    return "Pago pendiente";
})->name('payment.pending');

// LMS Student Area
Route::get('/lms/dashboard', function () {
    $enrollments = auth()->user()->enrollments()->with('course')->get();
    return view('lms.dashboard', compact('enrollments'));
})->middleware(['auth'])->name('lms.dashboard');

Route::get('/lms/player/{lesson:slug}', function (\App\Models\Lesson $lesson) {
    return view('lms.player', compact('lesson'));
})->name('lms.player')->middleware(['auth', 'enrollment']);

// TEMPORARY: Create test user
Route::get('/setup-test-user', function () {
    $user = \App\Models\User::updateOrCreate(
        ['email' => 'alumna@estudio.com'],
        [
            'name' => 'Alumna de Prueba',
            'password' => \Illuminate\Support\Facades\Hash::make('agostina2024'),
            'email_verified_at' => now(),
        ]
    );
    return "Usuario creado con éxito. <br>Email: alumna@estudio.com <br>Pass: agostina2024 <br><a href='/login'>Ir al Login</a>";
});

require __DIR__ . '/auth.php';
