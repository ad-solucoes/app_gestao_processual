<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoItemTemp extends Model
{
    protected $table = 'solicitacoes_itens_temp';
    protected $primaryKey = 'si_id';

    protected $fillable = [
        'si_solicitacao_id',
        'si_item',
        'si_objeto',
        'si_unidade',
        'si_marca',
        'si_modelo',
        'si_quantidade',
    ];   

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
            ->where('si_item', 'like', '%'.$val.'%')
            ->orWhere('si_objeto', 'like', '%'.$val.'%')
            ->orWhere('si_quantidade', 'like', '%'.$val.'%');
    }

    public function solicitacao(){
        return $this->belongsTo(Solicitacao::class, 'si_solicitacao_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
