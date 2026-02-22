<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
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
        $films = Film::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.films.index', compact('films'));
    }

    public function create()
    {
        $this->checkAdmin();
        return view('admin.films.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1',
            'genre' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'poster_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $data = $request->except('poster');
        
        // Обрабатываем загрузку файла
        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster_url'] = '/storage/' . $path;
        }

        // Если оба поля пустые, оставляем poster_url как null
        if (empty($data['poster_url']) && !$request->hasFile('poster')) {
            $data['poster_url'] = null;
        }

        Film::create($data);

        // Очищаем кеш фильмов
        $today = now()->format('Y-m-d');
        \Illuminate\Support\Facades\Cache::forget("films_today_{$today}");

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм успешно добавлен.');
    }

    public function edit($id)
    {
        $this->checkAdmin();
        $film = Film::findOrFail($id);
        return view('admin.films.edit', compact('film'));
    }

    public function update(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1',
            'genre' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'poster_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $film = Film::findOrFail($id);
        $data = $request->except('poster');
        
        // Обрабатываем загрузку файла
        if ($request->hasFile('poster')) {
            // Удаляем старое изображение если оно локальное
            if ($film->poster_url && strpos($film->poster_url, '/storage/posters/') === 0) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $film->poster_url));
            }
            
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster_url'] = '/storage/' . $path;
        }

        // Если URL пустой и файл не загружен, устанавливаем null
        if (empty($data['poster_url']) && !$request->hasFile('poster')) {
            $data['poster_url'] = null;
        }

        $film->update($data);

        // Очищаем кеш фильмов и сеансов
        $today = now()->format('Y-m-d');
        \Illuminate\Support\Facades\Cache::forget("films_today_{$today}");
        \App\Models\Session::clearSessionsCache($film->id);

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм успешно обновлен.');
    }

    public function destroy($id)
    {
        $this->checkAdmin();
        $film = Film::findOrFail($id);
        
        // Удаляем изображение если оно локальное
        if ($film->poster_url && strpos($film->poster_url, '/storage/posters/') === 0) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $film->poster_url));
        }
        
        $film->update(['is_active' => false]);

        // Очищаем кеш
        $today = now()->format('Y-m-d');
        \Illuminate\Support\Facades\Cache::forget("films_today_{$today}");
        \App\Models\Session::clearSessionsCache($film->id);

        return redirect()->route('admin.films.index')
            ->with('success', 'Фильм деактивирован.');
    }
}