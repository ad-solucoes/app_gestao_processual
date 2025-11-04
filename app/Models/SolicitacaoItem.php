<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoItem extends Model
{
    protected $table = 'solicitacoes_itens';
    protected $primaryKey = 'si_id';

    public $messages = [
        'si_ata_numero_ano.required' => 'O campo "Ata nº/Ano" é obrigatório.',
        'si_item.required' => 'O campo "Item Ref." é obrigatório.',
        'si_objeto.required' => 'O campo "Descrição do Objeto" é obrigatório.',
        'si_quantidade.required' => 'O campo "Quantidade" é obrigatório.',
        'si_valor_unitario.required' => 'O campo "Valor Unitário" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('si_ata_numero_ano', 'like', '%'.$val.'%');
    }

    public function solicitacao(){
        return $this->belongsTo(Solicitacao::class, 'si_solicitacao_id');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
