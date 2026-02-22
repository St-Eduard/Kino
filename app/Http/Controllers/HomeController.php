<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $today = now()->format('Y-m-d');
        
        $films = Cache::remember("films_today_{$today}", now()->addMinutes(30), function () {
            return Film::where('is_active', true)
                ->whereHas('sessions', function ($query) {
                    $query->where('is_active', true)
                        ->whereDate('start_time', today())
                        ->whereTime('start_time', '>=', '08:00:00') // Кинотеатр работает с 08:00
                        ->whereTime('start_time', '<=', '20:00:00'); // Последний сеанс должен начаться до 20:00 (чтобы закончиться до 23:00)
                })
                ->with(['sessions' => function ($query) {
                    $query->where('is_active', true)
                        ->whereDate('start_time', today())
                        ->whereTime('start_time', '>=', '08:00:00')
                        ->whereTime('start_time', '<=', '20:00:00')
                        ->orderBy('start_time');
                }])
                ->get();
        });

        return view('home', compact('films'));
    }
}