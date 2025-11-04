<?php

namespace App\Http\Livewire\Processos;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\Processo;
use App\Models\Orgao;

class Listagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $search_teste = false;
    public $sortBy = 'processo_data';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;

    public $orgaos = [];

    public $numero = '';
    public $data = '';
    public $orgao = '';
    public $tipo = '';
    public $licitado = '';
    public $numero_solicitacao = '';
    public $status;

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function mount()
    {
        if(!$this->search_teste){
            $this->sortBy = 'solicitacao_data';
            $this->sortDirection = 'desc';
        }

        $this->orgaos = Orgao::select(['orgao_id', 'orgao_nome'])
            ->join('solicitacoes', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
            ->where('orgao_status', 1)
            ->orderBy('orgao_nome')
            ->distinct('orgao_id')
            ->get();
    }

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function render(Processo $processo)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        $this->resultado();

        if(!$this->search_teste){
            $processos = $processo
                ->join('solicitacoes', 'processos.processo_solicitacao_id', '=', 'solicitacoes.solicitacao_id')
                ->join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
                ->when(auth()->user()->admin == '0', function($query){
                    return $query->where('solicitacao_orgao_id', auth()->user()->orgao_id);
                })
                ->orderBy($this->sortBy, $this->sortDirection)
                ->limit(10)
                ->get();
        }else{
            $processos = $processo
                ->join('solicitacoes', 'processos.processo_solicitacao_id', '=', 'solicitacoes.solicitacao_id')
                ->join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
                ->when(auth()->user()->admin == '0', function($query){
                    return $query->where('solicitacao_orgao_id', auth()->user()->orgao_id);
                })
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
                ->when($this->orgao, function($query){
                    return $query->where('solicitacao_orgao_id', $this->orgao);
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
                ->when($this->numero_solicitacao, function($query){
                    return $query->where('solicitacao_numero', 'like', '%'.$this->numero_solicitacao.'%');
                })
                ->when($this->status, function($query){
                    return $query->where('solicitacao_status', $this->status);
                })             
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }

        return view('livewire.processos.listagens', [
            'processos' => $processos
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
        if(!empty($this->numero) or !empty($this->data) or !empty($this->orgao) or !empty($this->tipo) or !empty($this->licitado) or !empty($this->numero_solicitacao)){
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
        $this->orgao = '';
        $this->tipo = '';
        $this->licitado = '';
        $this->numero_solicitacao = '';
        $this->status = '';
    }
}
