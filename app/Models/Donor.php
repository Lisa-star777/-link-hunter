<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    // Поля, которые можно заполнять массово
    protected $fillable = [
        'domain', 
        'title', 
        'topic', 
        'is_indexed', 
        'last_checked_at'
    ];

    // Преобразование типов данных
    protected $casts = [
        'is_indexed' => 'boolean',
        'last_checked_at' => 'datetime'
    ];

    // Связь: у одного донора много ссылок
    public function links()
    {
        return $this->hasMany(Link::class);
    }
}