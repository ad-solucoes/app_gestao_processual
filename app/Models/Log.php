<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Log extends Model
{
    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    protected $table = 'logs';
    protected $primaryKey = 'log_id';

    protected $fillable = [
        'log_tipo', 'log_data', 'log_descricao', 'log_usuario_id', 'log_ip_origem'
    ];

    public $messages = [
        'ano_letivo_nome.required' => 'O campo "Nome da Ação" é obrigatório.',
        'ano_letivo_nome.unique' => 'O campo "O valor informado já está em uso'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('log_data', 'like', '%'.$val.'%');
    }

    public function usuario(){
        return $this->belongsTo(User::class, 'log_usuario_id');
    }
}
