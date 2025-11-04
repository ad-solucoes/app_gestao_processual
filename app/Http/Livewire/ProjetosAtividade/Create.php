<?php

namespace App\Http\Livewire\ProjetosAtividade;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\ProjetoAtividade;

class Create extends Component
{
    public $display;
	public $projeto_atividade_codigo;
    public $projeto_atividade_nome;

    public function render()
    {
        return view('livewire.projetos_atividade.create');
    }

    private function resetInputFields(){
        $this->projeto_atividade_codigo = '';
        $this->projeto_atividade_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'projeto_atividade_codigo' => 'required|unique:projetos_atividade',
        'projeto_atividade_nome' => 'required|unique:projetos_atividade'
    ];

    protected $messages = [
        'projeto_atividade_nome.required' => 'O campo "Nome do Agrupamento de Assunto" é obrigatório.',
        'projeto_atividade_nome.unique' => 'Esta agrupamento de assunto já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateProjetoAtividade');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $projeto_atividade = ProjetoAtividade::Create($validatedData);
        
        if($projeto_atividade){
            Log::gerar_log('atividades', 'Cadastro de projeto/atividade '.$projeto_atividade->projeto_atividade_nome.', com ID #'.formatoId($projeto_atividade->projeto_atividade_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateProjetoAtividade');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['projeto_atividade' => $projeto_atividade]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
