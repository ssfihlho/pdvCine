<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SessaoModel extends Model
{
    use HasFactory;

    protected $table = 'sessoes';

    protected $fillable = [
        'filme_id',
        'sala',
        'data',
        'horario',
        'valor_ingresso',
        'tipo_exibicao',
        'idioma',
        'status',
    ];

    public function filme()
{
    return $this->belongsTo(FilmeModel::class, 'filme_id');
}
}
