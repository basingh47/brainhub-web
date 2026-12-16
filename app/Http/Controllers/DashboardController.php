<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    // The "Today" page
    public function __invoke(): View
    {
        $now = now(config('app.display_timezone'));

        $greeting = match (true) {
            $now->hour < 12 => 'Good morning',
            $now->hour < 17 => 'Good afternoon',
            default => 'Good evening',
        };

        return view('dashboard', [
            'greeting' => $greeting,
            'today' => $now->format('l, j F'),
        ]);
    }
}
