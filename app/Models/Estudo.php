<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Estudo extends Model
{
    protected $fillable = [
        'tema_id',
        'dia_estudo',
        'duracao_minutos',
        'tipo',
        'descricao'
    ];

    protected $casts = [
        'dia_estudo' => 'date',
    ];

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class);
    }
}
