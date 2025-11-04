<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Log as LogModel;

class LogController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Log|Exibir Log|Deletar Log', ['only' => ['index']]);
        $this->middleware('permission:Exibir Log', ['only' => ['show']]);
        $this->middleware('permission:Deletar Log', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('consultas.logs_atividade.index');
    }

    public static function gerar_log($tipo, $descricao)
    {
        $log = new LogModel();

        if($tipo == 'atividades'){
            $tipo = 1;
        }elseif($tipo == 'erros'){
            $tipo = 2;
        }elseif($tipo == 'acessos'){
            $tipo = 3;
        }

        return $insert = LogModel::create([
            'log_tipo'          => $tipo,
            'log_data'          => date('Y-m-d H:i:s'),
            'log_descricao'     => $descricao,
            'log_usuario_id'     => auth()->user()->id,
            'log_ip_origem'     => get_cliente_ip()
        ]);
    }

    public function get_cliente_ip() {
        $ipaddress = '';
        if(isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if(isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';

        return $ipaddress;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  LogModel $log
     * @return \Illuminate\Http\Response
     */
    public function show(LogModel $log)
    {
        return view('consultas.logs_atividade.show', [
            'log' => $log
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  LogModel $log
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, LogModel $log)
    {
        $validator = Validator::make($request->all(), [
            'dias' => 'required'
        ], $log->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data_anterior = date('Y-m-d H:i:s', strtotime("-{$request->dias} days", strtotime(date('Y-m-d'))));

        $delete = $log
            ->where('log_data', '<', $data_anterior)
            ->delete();

        if($delete){
            Log::gerar_log('atividades', 'Exclusão de logs antes de '.formatoDataHoraCompleta($data_anterior).', com sucesso');
            toastr()->success('Sucesso!', 'Registro deletado com sucesso');
        }else{
            toastr()->error('Opssss!', 'Erro ao deletar registro ou nenhum registro foi deletado');
        }

        return redirect()->route('consultas.logs_atividade.index');
    }
}
