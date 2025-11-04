<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\Log;

class LogsAtividadeUsuarioListagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $sortBy = 'log_data';
    public $sortDirection = 'desc';
    public $perPage = '10';
    public $currentPage = 1;
    public $searchTerm = '';

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function render(Log $log)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        $logs = $log
            ->search($this->searchTerm)
            ->where('log_usuario_id', auth()->user()->id)
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.logs-atividade-usuario-listagens', [
            'logs' => $logs
        ]);
    }

    public function setPage($url)
    {
        $this->currentPage = explode('page=', $url)[1];

        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });
    }
}
