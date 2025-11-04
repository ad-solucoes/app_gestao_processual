<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracao extends Model
{
    protected $table = 'configuracoes';

    protected $fillable = [
        'data_inicio_matricula_renovacao',
        'data_inicio_matricula_novatos',
        'dia_mes_limite_idade_serie',
    ];

    public $messages = [
        'data_inicio_matricula_renovacao.required' => 'O campo "Nome da Cor/Raça" é obrigatório.',
        'data_inicio_matricula_novatos.required' => 'O campo "Nome da Cor/Raça" é obrigatório.',
        'dia_mes_limite_idade_serie.required' => 'O campo "Nome da Cor/Raça" é obrigatório.'
    ];
}
