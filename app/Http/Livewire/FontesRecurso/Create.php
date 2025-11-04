<?php

namespace App\Http\Livewire\FontesRecurso;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\FonteRecurso;
use App\Models\Orgao;

class Create extends Component
{
	public $fonte_recurso_nome;
    public $fonte_recurso_orgao_id;

    public function mount()
    {
        if(!auth()->user()->admin){
            $this->fonte_recurso_orgao_id = auth()->user()->orgao_id;
        }
    }

    public function render()
    {
        $orgaos = Orgao::where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get();

        return view('livewire.fontes_recurso.create', [
            'orgaos' => $orgaos
        ]);
    }

    private function resetInputFields(){
        $this->fonte_recurso_orgao_id = '';
        $this->fonte_recurso_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'fonte_recurso_orgao_id' => 'required',
        'fonte_recurso_nome' => 'required|unique:fontes_recurso'
    ];

    protected $messages = [
        'fonte_recurso_nome.required' => 'O campo "Nome da Fonte de Recurso" é obrigatório.',
        'fonte_recurso_nome.unique' => 'Este fonte de recurso já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateFonteRecurso');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $fonte_recurso = FonteRecurso::Create($validatedData);
        
        if($fonte_recurso){
            Log::gerar_log('atividades', 'Cadastro de fonte de recurso '.$fonte_recurso->fonte_recurso_nome.', com ID #'.formatoId($fonte_recurso->fonte_recurso_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateFonteRecurso');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['fonte_recurso' => $fonte_recurso]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
