<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\Seat;
use Illuminate\Http\Request;

class HallController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $hall = Hall::create(['name' => $request->name]);
        return response()->json($hall);
    }

    public function update(Request $request, Hall $hall)
    {
        $request->validate([
            'rows' => 'required|integer|min:1|max:15',
            'cols' => 'required|integer|min:1|max:15',
        ]);
        $hall->update(['rows' => $request->rows, 'cols' => $request->cols]);
        return response()->json($hall);
    }

    public function destroy(Hall $hall)
    {
        $hall->delete();
        return response()->json(['ok' => true]);
    }

    public function saveSeats(Request $request, Hall $hall)
    {
        $seats = $request->input('seats', []);
        $hall->seats()->delete();
        foreach ($seats as $seat) {
            Seat::create([
                'hall_id' => $hall->id,
                'row' => $seat['row'],
                'col' => $seat['col'],
                'type' => $seat['type'],
            ]);
        }
        $hall->update(['rows' => $request->input('rows'), 'cols' => $request->input('cols')]);
        return response()->json(['ok' => true]);
    }

    public function getSeats(Hall $hall)
    {
        return response()->json($hall->seats);
    }

    public function toggle(Hall $hall)
    {
        $hall->update(['is_active' => !$hall->is_active]);
        return response()->json(['is_active' => $hall->is_active]);
    }
}