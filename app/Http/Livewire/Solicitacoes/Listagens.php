<?php

namespace App\Http\Livewire\Solicitacoes;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\Solicitacao;
use App\Models\Orgao;

class Listagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $search_teste = false;
    public $sortBy = 'solicitacao_data';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;
    
    public $orgaos = [];

    public $numero = '';
    public $data = '';
    public $orgao_id = '';
    public $tipo = '';
    public $licitado = '';
    public $fornecedor = '';

    public $status = '';

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function mount()
    {
        if(!$this->search_teste){
            $this->sortBy = 'solicitacao_data';
            $this->sortDirection = 'desc';
        }

        $this->orgaos = Orgao::select(['orgao_id', 'orgao_nome'])->join('solicitacoes', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')->where('orgao_status', 1)->orderBy('orgao_nome')->distinct('orgao_id')->get();
    }

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function definir_status($data)
    {
        $this->status = $data;
    }

    public function render(Solicitacao $solicitacao)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });



        $this->resultado();

        if(!$this->search_teste){
            if(auth()->user()->admin){
                $solicitacoes = $solicitacao
                    ->leftJoin('fornecedores', 'solicitacoes.solicitacao_fornecedor_id', '=', 'fornecedores.fornecedor_id')
                    ->join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
                    ->when($this->status, function($query){
                        return $query->where('solicitacao_status', $this->status);
                    })
                    ->orderBy($this->sortBy, $this->sortDirection)
                    ->limit(10)
                    ->get();
            }else{
                $solicitacoes = $solicitacao
                    ->leftJoin('fornecedores', 'solicitacoes.solicitacao_fornecedor_id', '=', 'fornecedores.fornecedor_id')
                    ->join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
                    ->where('solicitacao_orgao_id', auth()->user()->orgao_id)
                    ->when($this->status, function($query){
                        return $query->where('solicitacao_status', $this->status);
                    })
                    ->orderBy($this->sortBy, $this->sortDirection)
                    ->limit(10)
                    ->get();
            }
        }else{
            if(auth()->user()->admin){
                $solicitacoes = $solicitacao
                    ->leftJoin('fornecedores', 'solicitacoes.solicitacao_fornecedor_id', '=', 'fornecedores.fornecedor_id')
                    ->join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
                    ->when($this->numero, function($query){
                        return $query->where('solicitacao_numero', 'like', '%'.$this->numero.'%');
                    })
                    ->when($this->data, function($query){
                        if(validateDate($this->data, 'd/m/Y')){
                            return $query->where('solicitacao_data', converteData($this->data));
                        }elseif(!validateDate($this->data, 'd/m/Y') and strlen($this->data) >= 10){
                            return $query->where('solicitacao_data', false);
                        }
                    })
                    ->when($this->fornecedor, function($query){
                        if(is_numeric($this->fornecedor)){
                            return $query->where('fornecedor_numero', 'like', '%'.$this->fornecedor.'%');
                        }else{
                            return $query->where('fornecedor_nome', 'like', '%'.$this->fornecedor.'%');
                        }                    
                    })
                    ->when($this->orgao_id, function($query){
                        return $query->where('solicitacao_orgao_id', $this->orgao_id);
                    })
                    ->when($this->tipo, function($query){
                        return $query->where('solicitacao_tipo', $this->tipo);
                    })
                    ->when($this->licitado, function($query){
                        if($this->licitado == '2'){
                            $licitado = 0;
                        }else{
                            $licitado = $this->licitado;
                        }

                        return $query->where('solicitacao_licitado', 'like', '%'.$licitado.'%');
                    }) 
                    ->when($this->status, function($query){
                        return $query->where('solicitacao_status', $this->status);
                    })           
                    ->orderBy($this->sortBy, $this->sortDirection)
                    ->paginate($this->perPage);
            }else{
                $solicitacoes = $solicitacao
                    ->leftJoin('fornecedores', 'solicitacoes.solicitacao_fornecedor_id', '=', 'fornecedores.fornecedor_id')
                    ->join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
                    ->where('solicitacao_orgao_id', auth()->user()->orgao_id)
                    ->when($this->numero, function($query){
                        return $query->where('solicitacao_numero', 'like', '%'.$this->numero.'%');
                    })
                    ->when($this->data, function($query){
                        if(validateDate($this->data, 'd/m/Y')){
                            return $query->where('solicitacao_data', converteData($this->data));
                        }elseif(!validateDate($this->data, 'd/m/Y') and strlen($this->data) >= 10){
                            return $query->where('solicitacao_data', false);
                        }
                    })
                    ->when($this->fornecedor, function($query){
                        if(is_numeric($this->fornecedor)){
                            return $query->where('fornecedor_numero', 'like', '%'.$this->fornecedor.'%');
                        }else{
                            return $query->where('fornecedor_nome', 'like', '%'.$this->fornecedor.'%');
                        }                    
                    })
                    ->when($this->tipo, function($query){
                        return $query->where('solicitacao_tipo', $this->tipo);
                    })
                    ->when($this->licitado, function($query){
                        if($this->licitado == '2'){
                            $licitado = 0;
                        }else{
                            $licitado = $this->licitado;
                        }

                        return $query->where('solicitacao_licitado', 'like', '%'.$licitado.'%');
                    }) 
                    ->when($this->status, function($query){
                        return $query->where('solicitacao_status', $this->status);
                    })             
                    ->orderBy($this->sortBy, $this->sortDirection)
                    ->paginate($this->perPage);
            }
        }

        return view('livewire.solicitacoes.listagens', [
            'solicitacoes' => $solicitacoes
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
        if(!empty($this->numero) or !empty($this->data) or !empty($this->orgao_id) or !empty($this->tipo) or !empty($this->licitado) or !empty($this->fornecedor)){
            $this->search_teste = true;
        }else{
            $this->search_teste = false;
        }
    }

    public function limpar()
    {
        $this->search_teste = false;
        $this->numero = '';
        $this->data = '';
        $this->orgao_id = '';
        $this->tipo = '';
        $this->licitado = '';
        $this->fornecedor = '';
        $this->status = '';
    }
}
