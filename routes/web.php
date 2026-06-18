<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [SchoolController::class, 'index']);
Route::get('/sekolah/{id}', [SchoolController::class, 'show'])->name('sekolah.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute Edit & Update Sekolah (Bisa diakses Cabdin & Admin Sekolah masing-masing)
    Route::get('/sekolah/{id}/edit', [SchoolController::class, 'edit'])->name('sekolah.edit');
    Route::put('/sekolah/{id}', [SchoolController::class, 'update'])->name('sekolah.update');

    // Rute Khusus Super Admin (Cabdin) - Kelola Sekolah
    Route::get('/admin/sekolah', [SchoolController::class, 'adminIndex'])->name('admin.sekolah.index');
    Route::get('/admin/sekolah/create', [SchoolController::class, 'create'])->name('admin.sekolah.create');
    Route::post('/admin/sekolah', [SchoolController::class, 'store'])->name('admin.sekolah.store');
    Route::delete('/admin/sekolah/{id}', [SchoolController::class, 'destroySchool'])->name('admin.sekolah.destroy');

    // Rute Khusus Super Admin (Cabdin) - Kelola Akun Sekolah
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/admin/sekolah/export-pdf', [App\Http\Controllers\SchoolController::class, 'exportPdf'])->name('admin.sekolah.export_pdf')->middleware('auth');
});

require __DIR__.'/auth.php';