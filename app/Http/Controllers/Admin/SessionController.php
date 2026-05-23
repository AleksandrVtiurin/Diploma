<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\MovieSession;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'hall_id' => 'required|exists:halls,id',
            'movie_id' => 'required|exists:movies,id',
            'start_time' => 'required|date_format:H:i',
        ]);

        $session = MovieSession::create([
            'hall_id' => $request->hall_id,
            'movie_id' => $request->movie_id,
            'start_time' => today()->format('Y-m-d') . ' ' . $request->start_time . ':00',
        ]);

        return response()->json($session->load(['movie', 'hall']));
    }

    public function destroy(MovieSession $session)
    {
        $session->delete();
        return response()->json(['ok' => true]);
    }

    public function updatePrices(Request $request, Hall $hall)
    {
        $request->validate([
            'price_standard' => 'required|integer|min:0',
            'price_vip' => 'required|integer|min:0',
        ]);

        MovieSession::where('hall_id', $hall->id)->update([
            'price_standard' => $request->price_standard,
            'price_vip' => $request->price_vip,
        ]);

        return response()->json(['ok' => true]);
    }
}