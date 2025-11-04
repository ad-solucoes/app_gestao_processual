<?php

namespace App\Http\Livewire\Modalidades;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\Modalidade;

class Create extends Component
{
	public $modalidade_nome;

    public function render()
    {
        return view('livewire.modalidades.create');
    }

    private function resetInputFields(){
        $this->modalidade_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'modalidade_nome' => 'required|unique:modalidades'
    ];

    protected $messages = [
        'modalidade_nome.required' => 'O campo "Nome da Modalidade" é obrigatório.',
        'modalidade_nome.unique' => 'Esta modalidade já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateModalidade');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $modalidade = Modalidade::Create($validatedData);
        
        if($modalidade){
            Log::gerar_log('atividades', 'Cadastro de modalidade '.$modalidade->modalidade_nome.', com ID #'.formatoId($modalidade->modalidade_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateModalidade');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['modalidade' => $modalidade]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
