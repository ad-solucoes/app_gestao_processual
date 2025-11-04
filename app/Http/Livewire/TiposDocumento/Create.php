<?php

namespace App\Http\Livewire\TiposDocumento;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\TipoDocumento;

class Create extends Component
{
	public $display;
    public $tipo_documento_nome;

    public function render()
    {
        return view('livewire.tipos_documento.create');
    }

    private function resetInputFields(){
        $this->tipo_documento_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'tipo_documento_nome' => 'required|unique:tipos_documento'
    ];

    protected $messages = [
        'tipo_documento_nome.required' => 'O campo "Nome do tipo de documento" é obrigatório.',
        'tipo_documento_nome.unique' => 'Este tipo de documento já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateTipoDocumento');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $tipo_documento = TipoDocumento::Create($validatedData);
        
        if($tipo_documento){
            Log::gerar_log('atividades', 'Cadastro de tipo de documento '.$tipo_documento->tipo_documento_nome.', com ID #'.formatoId($tipo_documento->tipo_documento_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateTipoDocumento');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['tipo_documento' => $tipo_documento]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
