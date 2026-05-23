<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\MovieSession;
use App\Models\Seat;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:movie_sessions,id',
            'seats' => 'required|string',
        ]);

        $session = MovieSession::findOrFail($request->session_id);
        $seatIds = explode(',', $request->seats);
        $seats = Seat::whereIn('id', $seatIds)->get();

        // Проверка, не заняты ли места
        $taken = Ticket::where('movie_session_id', $session->id)
            ->whereIn('seat_id', $seatIds)
            ->exists();

        if ($taken) {
            return back()->withErrors(['seats' => 'Некоторые места уже заняты']);
        }

        // Если это подтверждение (второй шаг)
        if ($request->has('confirm')) {
            $tickets = [];
            foreach ($seats as $seat) {
                $ticket = Ticket::create([
                    'movie_session_id' => $session->id,
                    'seat_id' => $seat->id,
                    'booking_code' => strtoupper(Str::random(10)),
                ]);
                $tickets[] = $ticket;
            }

            // Возвращаем первый билет (или все)
            return redirect()->route('client.ticket', $tickets[0]->booking_code);
        }

        // Первый шаг — показать подтверждение
        $totalPrice = 0;
        foreach ($seats as $seat) {
            $totalPrice += $seat->type === 'vip' ? $session->price_vip : $session->price_standard;
        }
        $seatNumbers = $seats->map(fn($s) => $s->row . ' ряд, ' . $s->col . ' место')->implode(', ');

        return view('client.payment', compact('session', 'seatNumbers', 'totalPrice', 'seats'))
            ->with('seats', $request->seats);
    }

    public function show($code)
    {
        $ticket = Ticket::where('booking_code', $code)
            ->with(['session.movie', 'session.hall', 'seat'])
            ->firstOrFail();

        return view('client.ticket', compact('ticket'));
    }
}