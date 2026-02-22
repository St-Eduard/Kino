<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'film_id',
        'start_time',
        'end_time',
        'price',
        'is_active',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public static function getCachedSessions($filmId = null)
    {
        $cacheKey = $filmId ? "sessions_film_{$filmId}" : 'sessions_all';
        
        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($filmId) {
            $query = self::with('film')
                ->where('is_active', true)
                ->where('start_time', '>=', now())
                ->orderBy('start_time');
            
            if ($filmId) {
                $query->where('film_id', $filmId);
            }
            
            return $query->get();
        });
    }

    public static function clearSessionsCache($filmId = null)
    {
        Cache::forget('sessions_all');
        if ($filmId) {
            Cache::forget("sessions_film_{$filmId}");
        }
    }
}