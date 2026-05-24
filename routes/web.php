<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CommentController;

use App\Models\Ticket;

/*
|--------------------------------------------------------------------------
| WRoutes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {

    return redirect('/login');

});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if (auth()->user()->role == 'employee') {

        $tickets = Ticket::where(
            'user_id',
            auth()->id()
        );

        return view('employee.dashboard', [

            'totalTickets' => $tickets->count(),

            'openTickets' => (clone $tickets)
                                ->where('status', 'open')
                                ->count(),

            'resolvedTickets' => (clone $tickets)
                                ->where('status', 'resolved')
                                ->count(),

            'pendingTickets' => (clone $tickets)
                                ->whereIn('status', [
                                    'open',
                                    'in_progress'
                                ])
                                ->count()
        ]);

    } else {

        $tickets = Ticket::query();

        return view('support.dashboard', [

            'totalTickets' => $tickets->count(),

            'openTickets' => (clone $tickets)
                                ->where('status', 'open')
                                ->count(),

            'resolvedTickets' => (clone $tickets)
                                ->where('status', 'resolved')
                                ->count(),

            'pendingTickets' => (clone $tickets)
                                ->whereIn('status', [
                                    'open',
                                    'in_progress'
                                ])
                                ->count()
        ]);
    }

})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Ticket Routes
    |--------------------------------------------------------------------------
    */

    Route::resource('tickets', TicketController::class);

    /*
    |--------------------------------------------------------------------------
    | Comment Routes
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/tickets/{ticket}/comments',
        [CommentController::class, 'store']
    )->name('comments.store');

});

require __DIR__.'/auth.php';