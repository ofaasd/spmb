<?php

use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PrivateDocumentController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\StudentPortalController;
use App\Livewire\RegistrationWizard;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Landing Page & Menu Utama)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/tahapan-pendaftaran', [PublicController::class, 'steps'])->name('steps');

// Autentikasi User (Calon Murid Baru) - Tanpa tombol login admin di frontend
Route::middleware('guest')->group(function () {
    Route::get('/login', [StudentAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [StudentAuthController::class, 'login']);
    Route::get('/register', [StudentAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [StudentAuthController::class, 'register']);
});

Route::post('/logout', [StudentAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Portal Calon Murid & Form Pendaftaran Livewire
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/daftar', RegistrationWizard::class)->name('registration.form');

    // Halaman Pembayaran & Lapor Bayar
    Route::get('/pembayaran/{registration}', [PaymentController::class, 'show'])
        ->name('student.payment.show');
    Route::post('/pembayaran/{registration}', [PaymentController::class, 'store'])
        ->name('student.payment.store');
    Route::get('/berkas-pembayaran/{payment}', [PaymentController::class, 'showProof'])
        ->middleware('signed')
        ->name('payment.proof');

    // Cetak PDF Dokumen Resmi
    Route::get('/portal/pdf/bukti/{registration}', [StudentPortalController::class, 'downloadProof'])
        ->name('student.pdf.proof');
    Route::get('/portal/pdf/kartu-ujian/{registration}', [StudentPortalController::class, 'downloadExamCard'])
        ->name('student.pdf.exam-card');
    Route::get('/portal/pdf/kelulusan/{registration}', [StudentPortalController::class, 'downloadAnnouncement'])
        ->name('student.pdf.announcement');

    // Akses Berkas Private (local disk) melalui Signed Route
    Route::get('/berkas-private/{registration}/{field}', [PrivateDocumentController::class, 'show'])
        ->middleware('signed')
        ->name('private.document');
});
