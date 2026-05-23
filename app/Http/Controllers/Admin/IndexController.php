<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\MovieSession;

class IndexController extends Controller
{
    public function index()
    {
        $halls = Hall::with('seats')->get();
        $movies = Movie::all();
        $sessions = MovieSession::with(['movie', 'hall'])->get();
        return view('admin.index', compact('halls', 'movies', 'sessions'));
    }
}