<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    // Поля для массового заполнения
    protected $fillable = [
        'donor_id',
        'donor_url', 
        'target_url', 
        'anchor', 
        'rel', 
        'is_suspicious', 
        'note'
    ];

    // Преобразование типов
    protected $casts = [
        'is_suspicious' => 'boolean'
    ];

    // Связь: каждая ссылка принадлежит одному донору
    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    // Автоматически подгружаем донора при запросе ссылки
    protected $with = ['donor'];
}