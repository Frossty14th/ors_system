<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestController;
use App\Models\OcnRequest;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $counts = [
        'resubmit'   => OcnRequest::where('status', 'resubmit')->count(),
        'verifying'  => OcnRequest::where('status', 'pending')->count(),
        'approval'   => OcnRequest::where('status', 'verified')->count(),
        'processing' => OcnRequest::where('status', 'approved')->count(),
        'cancelled'  => OcnRequest::where('status', 'cancelled')->count(),
        'completed'  => OcnRequest::where('status', 'completed')->count(),
    ];

    $live_requests = OcnRequest::latest()->take(10)->get();

    return view('dashboard', compact('counts', 'live_requests'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- OCN REQUEST SYSTEM ROUTES ---

    // 1. The List View (All Records)
    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');

    // 2. The Form View (Create)
    Route::get('/requests/ocn', [RequestController::class, 'create'])->name('requests.ocn');

    // 3. The Submit Logic (Store) - Matches your ocn.blade.php form action
    Route::post('/requests/ocn', [RequestController::class, 'store'])->name('ocn.store');

    // The {id} is a placeholder for the specific request number
    Route::get('/requests/{id}', [RequestController::class, 'show'])->name('requests.show');
    Route::patch('/requests/{id}/status', [RequestController::class, 'updateStatus'])->name('requests.updateStatus');
}); // <--- THIS WAS MISSING!



require __DIR__ . '/auth.php';
