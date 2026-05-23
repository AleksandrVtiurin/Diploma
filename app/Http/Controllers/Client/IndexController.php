<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\MovieSession;
use Carbon\Carbon;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', today()->format('Y-m-d'));
        $carbonDate = Carbon::parse($date);

        // Дни для навигации
        $days = [];
        $startOfWeek = today()->startOfWeek();
        for ($i = 0; $i < 7; $i++) {
            $d = $startOfWeek->copy()->addDays($i);
            $classes = ['page-nav__day'];
            if ($d->isToday()) $classes[] = 'page-nav__day_today';
            if ($d->format('Y-m-d') === $carbonDate->format('Y-m-d')) $classes[] = 'page-nav__day_chosen';
            if ($d->isWeekend()) $classes[] = 'page-nav__day_weekend';

            $days[] = [
                'date' => $d->format('Y-m-d'),
                'week' => $d->isoFormat('dd'),
                'number' => $d->format('j'),
                'class' => implode(' ', $classes),
            ];
        }

        $movies = Movie::whereHas('sessions', function ($q) use ($carbonDate) {
            $q->whereDate('start_time', $carbonDate)
              ->whereHas('hall', fn($h) => $h->where('is_active', true));
        })->with(['sessions' => function ($q) use ($carbonDate) {
            $q->whereDate('start_time', $carbonDate)
              ->with('hall');
        }])->get();

        return view('client.index', compact('movies', 'days'));
    }
}