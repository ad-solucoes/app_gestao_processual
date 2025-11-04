<?php

namespace App\Http\Livewire\Licitacoes;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\Licitacao;
use App\Models\Modalidade;

class Listagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $search_teste = false;
    public $sortBy = 'licitacao_data_inicio';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;

    public $modalidades = [];

    public $numero = '';
    public $fornecedor = '';
    public $data_inicial = '';
    public $data_termino = '';
    public $modalidade = '';
    public $status;

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function mount()
    {
        if(!$this->search_teste){
            $this->sortBy = 'licitacao_data_inicio';
            $this->sortDirection = 'desc';
        }

        $this->modalidades = Modalidade::get();
    }

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function render(Licitacao $licitacao)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        $this->resultado();

        if(!$this->search_teste){
            $licitacoes = $licitacao
                ->join('fornecedores', 'licitacoes.licitacao_fornecedor_id', '=', 'fornecedores.fornecedor_id')
                ->join('modalidades', 'licitacoes.licitacao_modalidade_id', '=', 'modalidades.modalidade_id')
                ->orderBy($this->sortBy, $this->sortDirection)
                ->limit(10)
                ->get();
        }else{
            $licitacoes = $licitacao
                ->join('fornecedores', 'licitacoes.licitacao_fornecedor_id', '=', 'fornecedores.fornecedor_id')
                ->join('modalidades', 'licitacoes.licitacao_modalidade_id', '=', 'modalidades.modalidade_id')
                ->when($this->numero, function($query){
                    return $query->where('licitacao_numero', 'like', '%'.$this->numero.'%');
                })
                ->when($this->fornecedor, function($query){
                    if(is_numeric($this->fornecedor)){
                        return $query->where('fornecedor_numero', 'like', '%'.$this->fornecedor.'%');
                    }else{
                        return $query->where('fornecedor_nome', 'like', '%'.$this->fornecedor.'%');
                    }                    
                })
                ->when($this->modalidade, function($query){
                    return $query->where('licitacao_modalidade_id', $this->modalidade);
                })
                ->when($this->data_inicial, function($query){
                    if(validateDate($this->data_inicial, 'd/m/Y')){
                        return $query->where('licitacao_data_inicio', converteData($this->data_inicial));
                    }elseif(!validateDate($this->data_inicial, 'd/m/Y') and strlen($this->data_inicial) >= 10){
                        return $query->where('licitacao_data_inicio', false);
                    }
                })
                ->when($this->data_termino, function($query){
                    if(validateDate($this->data_termino, 'd/m/Y')){
                        return $query->where('licitacao_data_termino', converteData($this->data_termino));
                    }elseif(!validateDate($this->data_termino, 'd/m/Y') and strlen($this->data_termino) >= 10){
                        return $query->where('licitacao_data_termino', false);
                    }
                })   
                ->when($this->status, function($query){
                    return $query->where('licitacao_status', $this->status);
                })             
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }

        return view('livewire.licitacoes.listagens', [
            'licitacoes' => $licitacoes
        ]);
    }

    public function setPage($url)
    {
        $this->currentPage = explode('page=', $url)[1];

        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });
    }

    public function atualizando()
    {
        if($this->searchTerm){
            $this->currentPage = 1;
            $this->selectedRegisters = [];
            $this->selectAll = false;
        }
    }

    public function resultado()
    {
        if(!empty($this->numero) or !empty($this->fornecedor) or !empty($this->data_inicial) or !empty($this->data_termino) or !empty($this->modalidade) or !empty($this->status)){
            $this->search_teste = true;
        }else{
            $this->search_teste = false;
        }
    }

    public function limpar()
    {
        $this->search_teste = false;
        $this->numero = '';
        $this->fornecedor = '';
        $this->data_inicial = '';
        $this->data_termino = '';
        $this->modalidade = '';
        $this->status = '';
    }
}
