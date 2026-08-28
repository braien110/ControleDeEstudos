<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tema extends Model
{
    protected $fillable = ['nome_tema', 'descricao_tema'];

    public function estudos(): HasMany
    {
        return $this->hasMany(Estudo::class);
    }
}
