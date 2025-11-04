<?php

namespace App\Http\Livewire\Programas;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\Programa;

class Create extends Component
{
    public $display;
	public $programa_codigo;
    public $programa_nome;

    public function render()
    {
        return view('livewire.programas.create');
    }

    private function resetInputFields(){
        $this->programa_codigo = '';
        $this->programa_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'programa_codigo' => 'required|unique:programas',
        'programa_nome' => 'required|unique:programas'
    ];

    protected $messages = [
        'programa_nome.required' => 'O campo "Nome do Agrupamento de Assunto" é obrigatório.',
        'programa_nome.unique' => 'Esta agrupamento de assunto já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreatePrograma');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $programa = Programa::Create($validatedData);
        
        if($programa){
            Log::gerar_log('atividades', 'Cadastro de programa '.$programa->programa_nome.', com ID #'.formatoId($programa->programa_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreatePrograma');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['programa' => $programa]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
