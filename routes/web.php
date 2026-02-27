<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return redirect('login');
});

Route::post('/webhooks/check-available-balance', [HomeController::class, 'checkAvailableBalance']);

Route::get('/dashboard', function () {
    if (Auth::check()) {
        $user = Auth::user();
        // Redirect based on user type
        if ($user->type === 'admin') {
            return redirect()->route('admin.dashboard');
        } 
    }
    return redirect('login');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/lang/{locale}', function ($locale, Request $request) {
    if (in_array($locale, ['en'])) {
        session(['locale' => $locale]);
        App::setLocale($locale);
    }
    return back();
});

Route::get('/logout', function () {
    if (Auth::check()) {
        Auth::logout();
        return redirect('/login');
    }
    return redirect('/login');
})->name('web.logout');


Route::get('/run-seeder', function () {
    try {
        // Run the main DatabaseSeeder class
        Artisan::call('db:seed', [
            '--class' => 'DatabaseSeeder',
            '--force' => true, // required if app is in production
        ]);

        return "✅ DatabaseSeeder has been executed successfully.";
    } catch (\Exception $e) {
        return "❌ Error running seeder: " . $e->getMessage();
    }
});

require __DIR__.'/auth.php';
