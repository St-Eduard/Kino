<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Session;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function show($id)
    {
        $film = Film::findOrFail($id);
        
        // Получаем все активные сеансы фильма (не только на сегодня)
        $sessions = Session::where('film_id', $film->id)
            ->where('is_active', true)
            ->where('start_time', '>=', now())
            ->orderBy('start_time')
            ->get();
        
        return view('films.show', compact('film', 'sessions'));
    }
}