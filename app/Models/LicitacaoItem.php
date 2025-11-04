<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LicitacaoItem extends Model
{
    protected $table = 'licitacoes_itens';
    protected $primaryKey = 'li_id';

    protected $fillable = [
        'li_licitacao_id',
        'li_item',
        'li_objeto',
        'li_unidade',
        'li_marca',
        'li_modelo',
        'li_quantidade',
        'li_valor_unitario'
    ];   

    public $messages = [
        'li_ata_numero_ano.required' => 'O campo "Ata nº/Ano" é obrigatório.',
        'li_item.required' => 'O campo "Item Ref." é obrigatório.',
        'li_objeto.required' => 'O campo "Descrição do Objeto" é obrigatório.',
        'li_quantidade.required' => 'O campo "Quantidade" é obrigatório.',
        'li_valor_unitario.required' => 'O campo "Valor Unitário" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('li_item', 'like', '%'.$val.'%')
            ->orWhere('li_objeto', 'like', '%'.$val.'%')
            ->orWhere('li_unidade', 'like', '%'.$val.'%')
            ->orWhere('li_marca', 'like', '%'.$val.'%')
            ->orWhere('li_modelo', 'like', '%'.$val.'%');
    }

    public function licitacao(){
        return $this->belongsTo(Licitacao::class, 'li_licitacao_id');
    }

    public function item_solicitacao_vinculo(){
        return $this->hasOne(SolicitacaoItem::class, 'si_item_vinculo_id');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
