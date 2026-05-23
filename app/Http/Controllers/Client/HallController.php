<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\MovieSession;

class HallController extends Controller
{
    public function show(MovieSession $session)
    {
        $session->load(['movie', 'hall.seats', 'tickets']);
        return view('client.hall', compact('session'));
    }
}