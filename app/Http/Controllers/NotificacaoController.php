<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Notificacao;
use App\Models\User as Usuario;

class NotificacaoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Notificacao|Exibir Notificacao|Deletar Notificacao', ['only' => ['index']]);
        $this->middleware('permission:Exibir Notificacao', ['only' => ['show']]);
        $this->middleware('permission:Deletar Notificacao', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('notificacoes.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Notificacao $notificacao)
    {
        $notificacao->data = json_decode($notificacao->data);

        return view('notificacoes.show', [
            'notificacao' => $notificacao
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Notificacao $notificacao)
    {    
        if($notificacao->delete()){
            Log::gerar_log('atividades', 'Exclusão de elemento de despesa '.$notificacao->notificacao_nome.', com ID #'.formatoId($notificacao->notificacao_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('notificacoes.index');
    }
}
