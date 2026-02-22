<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'section',
        'row',
        'number',
        'status',
    ];

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }

    public static function getCachedSeats($sessionId)
    {
        return Cache::remember("seats_session_{$sessionId}", now()->addMinutes(30), function () use ($sessionId) {
            return self::where('session_id', $sessionId)
                ->with('ticket')
                ->get()
                ->groupBy('section')
                ->map(function ($sectionSeats) {
                    return $sectionSeats->groupBy('row');
                });
        });
    }

    public static function clearSeatsCache($sessionId)
    {
        Cache::forget("seats_session_{$sessionId}");
    }
}