<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'duration',
        'genre',
        'director',
        'poster_url',
        'is_active',
    ];

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function activeSessions()
    {
        return $this->sessions()->where('is_active', true);
    }
}