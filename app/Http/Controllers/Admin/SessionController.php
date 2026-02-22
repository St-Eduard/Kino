<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Session;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SessionController extends Controller
{
    protected function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещен. Только для администраторов.');
        }
    }

    public function index()
    {
        $this->checkAdmin();
        $sessions = Session::with('film')
            ->orderBy('start_time', 'desc')
            ->paginate(10);
            
        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        $this->checkAdmin();
        $films = Film::where('is_active', true)->get();
        return view('admin.sessions.create', compact('films'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();
        
        // Проверяем рабочее время кинотеатра
        $startTime = new \DateTime($request->start_time);
        $startHour = (int)$startTime->format('H');
        $endTime = (clone $startTime)->modify('+3 hours');
        $endHour = (int)$endTime->format('H');
        
        if ($startHour < 8 || $endHour > 23) {
            return redirect()->back()->with('error', 'Кинотеатр работает с 08:00 до 23:00. Сеанс должен начинаться не раньше 08:00 и заканчиваться не позже 23:00.');
        }
        
        $request->validate([
            'film_id' => 'required|exists:films,id',
            'start_time' => 'required|date|after:now',
            'price' => 'required|numeric|min:0',
        ]);

        // Проверяем, что не пересекается с другими сеансами
        $existingSessions = Session::where('is_active', true)
            ->whereDate('start_time', $startTime->format('Y-m-d'))
            ->where(function($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $startTime)
                            ->where('end_time', '>', $endTime);
                    });
            })
            ->exists();
        
        if ($existingSessions) {
            return redirect()->back()->with('error', 'Сеанс пересекается с уже существующим сеансом в это время.');
        }

        DB::transaction(function () use ($request, $endTime) {
            // Создаем сеанс
            $session = Session::create([
                'film_id' => $request->film_id,
                'start_time' => $request->start_time,
                'end_time' => $endTime,
                'price' => $request->price,
                'is_active' => true,
            ]);

            // Создаем места для сеанса (80 мест: 4 секции по 20 мест = 2 ряда по 10 мест)
            $seats = [];
            for ($section = 1; $section <= 4; $section++) {
                for ($row = 1; $row <= 2; $row++) { // 2 ряда в каждой секции
                    for ($number = 1; $number <= 10; $number++) { // 10 мест в ряду
                        $seats[] = [
                            'session_id' => $session->id,
                            'section' => $section,
                            'row' => $row,
                            'number' => $number,
                            'status' => 'available',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }

            Seat::insert($seats);
        });

        // Очищаем кеш
        \App\Models\Session::clearSessionsCache();
        $today = now()->format('Y-m-d');
        \Illuminate\Support\Facades\Cache::forget("films_today_{$today}");

        return redirect()->route('admin.sessions.index')
            ->with('success', 'Сеанс успешно создан с 80 местами (4 секции по 2 ряда по 10 мест).');
    }
    public function edit($id)
    {
        $this->checkAdmin();
        $session = Session::with('film')->findOrFail($id);
        $films = Film::where('is_active', true)->get();
        
        return view('admin.sessions.edit', compact('session', 'films'));
    }

    public function update(Request $request, $id)
    {
        $this->checkAdmin();
        
        // Проверяем рабочее время кинотеатра
        $startTime = new \DateTime($request->start_time);
        $startHour = (int)$startTime->format('H');
        $endTime = (clone $startTime)->modify('+3 hours');
        $endHour = (int)$endTime->format('H');
        
        if ($startHour < 8 || $endHour > 23) {
            return redirect()->back()->with('error', 'Кинотеатр работает с 08:00 до 23:00. Сеанс должен начинаться не раньше 08:00 и заканчиваться не позже 23:00.');
        }
        
        $request->validate([
            'film_id' => 'required|exists:films,id',
            'start_time' => 'required|date',
            'price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $session = Session::findOrFail($id);
        
        // Проверяем пересечение сеансов (исключая текущий сеанс)
        $existingSessions = Session::where('is_active', true)
            ->where('id', '!=', $id)
            ->whereDate('start_time', $startTime->format('Y-m-d'))
            ->where(function($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $startTime)
                            ->where('end_time', '>', $endTime);
                    });
            })
            ->exists();
        
        if ($existingSessions) {
            return redirect()->back()->with('error', 'Сеанс пересекается с уже существующим сеансом в это время.');
        }
        
        $session->update([
            'film_id' => $request->film_id,
            'start_time' => $request->start_time,
            'end_time' => $endTime,
            'price' => $request->price,
            'is_active' => $request->is_active ?? true,
        ]);

        // Очищаем кеш
        \App\Models\Session::clearSessionsCache();
        \App\Models\Seat::clearSeatsCache($session->id);
        $today = now()->format('Y-m-d');
        \Illuminate\Support\Facades\Cache::forget("films_today_{$today}");

        return redirect()->route('admin.sessions.index')
            ->with('success', 'Сеанс успешно обновлен.');
    }

    public function destroy($id)
    {
        $this->checkAdmin();
        $session = Session::findOrFail($id);
        $session->update(['is_active' => false]);

        // Очищаем кеш
        \App\Models\Session::clearSessionsCache();
        \App\Models\Seat::clearSeatsCache($session->id);

        return redirect()->route('admin.sessions.index')
            ->with('success', 'Сеанс деактивирован.');
    }
}