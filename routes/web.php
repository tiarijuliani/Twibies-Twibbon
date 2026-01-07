<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrameController;
use App\Models\Frame;
use App\Models\TwibbonLog;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (USER / TWIBBON)
|--------------------------------------------------------------------------
| Halaman ini bisa diakses TANPA login
*/

Route::get('/', function () {
    // halaman user / twibbon
    return view('twibbon');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES (DEFAULT LARAVEL)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
| Hanya user dengan role = admin
*/

Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('frames', FrameController::class);

        // ================== TAMBAHAN ADMIN PROFILE ==================
        Route::get('/profile', function () {
            return view('admin.profile');
        })->name('profile');
    });

/*
|--------------------------------------------------------------------------
| API ROUTES (DIPAKAI twibbon.js)
|--------------------------------------------------------------------------
*/

Route::get('/api/frames', function () {
    return Frame::where('status', 'active')->get();
});

Route::post('/api/twibbon-log', function (Request $request) {

    $filename = null;

    if ($request->image) {
        $image = str_replace('data:image/png;base64,', '', $request->image);
        $image = base64_decode($image);

        if (!File::exists(public_path('img/result'))) {
            File::makeDirectory(public_path('img/result'), 0755, true);
        }

        $filename = 'twibbon_' . time() . '_' . Str::random(5) . '.png';
        file_put_contents(public_path('img/result/' . $filename), $image);
    }

    TwibbonLog::create([
        'frame_url' => $request->frame_url,
        'image_path' => $filename,
        'ip_address' => request()->ip(),
        'user_agent' => substr(request()->userAgent(), 0, 255)
    ]);
    
Route::get('/twibbon-logs', function () {
    $logs = TwibbonLog::latest()->get();
    return view('admin.twibbon_logs.index', compact('logs'));
})->name('twibbon.logs');
    return response()->json(['success' => true]);
});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (LOGIN, REGISTER, LOGOUT)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
