<?php

namespace App\Http\Livewire\Solicitacoes;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\LicitacaoItem;
use App\Models\SolicitacaoItem;

class VincularLicitacao extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $search_teste = false;
    public $sortBy = 'created_at';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;
    public $searchTerm = '';

    public $numero = '';
    public $data = '';
    public $orgao = '';
    public $tipo = '';
    public $licitado = '';
    public $status;

    public $solicitacao;
    public $itens_selecionados = [];
    public $itens_checados;

    public $qtde_item = [];

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function mount()
    {
        $rgs = LicitacaoItem::where('li_licitacao_id', $this->solicitacao->licitacao->licitacao_id)->get();
        foreach($rgs as $key => $row){
            $this->qtde_item[$row->li_id] = 1;
        }      

        $itens = SolicitacaoItem::where('si_solicitacao_id', $this->solicitacao->solicitacao_id)->get();  
        foreach($itens as $key => $row){
            $this->itens_selecionados[$row->si_item_vinculo_id] = 1;
        } 
    }

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function render(LicitacaoItem $item)
    {
        $itens = $item
            ->where('li_licitacao_id', $this->solicitacao->licitacao->licitacao_id)
            ->search($this->searchTerm)
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.solicitacoes.vincular_licitacao', [
            'itens' => $itens
        ]);
    }

    public function setPage($url)
    {
        $this->currentPage = explode('page=', $url)[1];

        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });
    }

    public function create()
    {
    	$this->emit('openModalVincularLicitacao');
    }

    public function cancel()
    {
        $this->limpar();
        $this->resetValidation();
    }

    public function atualizando()
    {
        if($this->searchTerm){
            $this->currentPage = 1;
            $this->selectedRegisters = [];
            $this->selectAll = false;
        }
    }

    public function vincular()
    {
        $item = '';

        foreach($this->itens_selecionados as $key => $value){
            if($value == true){
                $rg = LicitacaoItem::where('li_id', $key)->first();

                $item = new SolicitacaoItem();

                $item->si_solicitacao_id = $this->solicitacao->solicitacao_id;
                $item->si_item = $rg->li_item;
                $item->si_objeto = $rg->li_objeto;
                $item->si_unidade = $rg->li_unidade;
                $item->si_marca = $rg->li_marca;
                $item->si_modelo = $rg->li_modelo;
                $item->si_quantidade = $this->qtde_item[$rg->li_id];
                $item->si_valor_unitario = $rg->li_valor_unitario;
                $item->si_item_vinculo_id = $rg->li_id;
                $item->save();
            }else{
                $this->emit('closeModalVincularLicitacao');
                $this->limpar();

                // toastr()->warning('Nenhum vínculo realizado.', 'Alerta!');
                return redirect()->to('movimentacoes/solicitacoes/'.$this->solicitacao->solicitacao_id.'/exibir/#itens');
            }
        }

        $this->emit('closeModalVincularLicitacao');
        $this->limpar();

        if($item){
            $this->solicitacao->atualiza_status();
            
            Log::gerar_log('atividades', 'Vinculado item de licitação à solicitação '.$this->solicitacao->solicitacao_numero.', com ID #'.formatoId($item->si_id, 6).' com sucesso');
            alert()->success('Vínculo realizado com sucesso.');
            toastr()->success('Vínculo realizado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao realizar vínculo.', 'Opssss!');
        }

        return redirect()->to('movimentacoes/solicitacoes/'.$this->solicitacao->solicitacao_id.'/exibir/#itens');
    }

    public function limpar()
    {
        $this->search_teste = false;
        $this->numero = '';
        $this->data = '';
        $this->orgao = '';
        $this->tipo = '';
        $this->licitado = '';
        $this->status = '';
    }
}
