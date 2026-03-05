<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // Especifica os campos que podem ser preenchidos em massa
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'completed'
    ];


    // agora due_date vira automaticamente um objeto de data (Carbon).
    // E completed vira boolean real.

    protected $casts = [
    'due_date' => 'date',
    'completed' => 'boolean',
];

}
