<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ItensLicitacaoImport;
use App\Exports\ItensLicitacaoExport;

use App\Models\Licitacao;
use App\Models\LicitacaoItem;
use App\Models\LicitacaoItemTemp;
use App\Models\Fornecedor;
use App\Models\Modalidade;
use App\Models\Solicitacao;
use App\Models\Orgao;

class LicitacaoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Licitacao|Adicionar Licitacao|Exibir Licitacao|Editar Licitacao|Deletar Licitacao', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Licitacao', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Licitacao', ['only' => ['show']]);
        $this->middleware('permission:Editar Licitacao', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Licitacao', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('licitacoes.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Orgao $orgao, Fornecedor $fornecedor, Modalidade $modalidade)
    {
        return view('licitacoes.create', [
            'orgaos' => $orgao->where('orgao_status', 1)->orderBy('orgao_nome')->get(),
            'fornecedores' => $fornecedor->where('fornecedor_status', 1)->orderBy('fornecedor_nome')->get(),
            'modalidades' => $modalidade->where('modalidade_status', 1)->orderBy('modalidade_nome')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Licitacao $licitacao)
    {
        $validator = Validator::make($request->all(), [
            'licitacao_fornecedor_id' => 'required',
            'licitacao_modalidade_id' => 'required',
            'licitacao_contrato_upload' => 'nullable|mimes:pdf|max:10000',
            'licitacao_numero' => 'required',
            'licitacao_representante_cpf' => 'nullable|cpf',
            'licitacao_data_inicio' => 'required|date_format:d/m/Y',
            'licitacao_data_termino' => 'required|date_format:d/m/Y'
        ], $licitacao->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if($request->hasFile('licitacao_contrato_upload')){
            $nome_documento = uniqid(date('HisYmd')).'.pdf';

            $request->file('licitacao_contrato_upload')->storeAs('contratos', $nome_documento, 'public');
            $licitacao->licitacao_contrato_upload = $nome_documento;
        }

        $licitacao->licitacao_orgao_id = $request->licitacao_orgao_id;
        $licitacao->licitacao_fornecedor_id = $request->licitacao_fornecedor_id;
        $licitacao->licitacao_modalidade_id = $request->licitacao_modalidade_id;
        $licitacao->licitacao_numero = $request->licitacao_numero;
        $licitacao->licitacao_representante_nome = $request->licitacao_representante_nome;
        $licitacao->licitacao_representante_cpf = $request->licitacao_representante_cpf;
        $licitacao->licitacao_representante_rg = $request->licitacao_representante_rg;
        $licitacao->licitacao_ata_numero_ano = $request->licitacao_ata_numero_ano;
        $licitacao->licitacao_data_inicio = converteData($request->licitacao_data_inicio);
        $licitacao->licitacao_data_termino = converteData($request->licitacao_data_termino);
        $licitacao->created_user_id = auth()->user()->id;
        $licitacao->save();

        if($licitacao){
            Log::gerar_log('atividades', 'Cadastro de licitação '.$licitacao->licitacao_numero.', com ID #'.formatoId($licitacao->licitacao_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Licitacao $licitacao)
    {
        return view('licitacoes.show', [
            'licitacao' => $licitacao
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Licitacao $licitacao, Orgao $orgao, Fornecedor $fornecedor, Modalidade $modalidade)
    {
        return view('licitacoes.edit', [
            'licitacao' => $licitacao,
            'orgaos' => $orgao->where('orgao_status', 1)->orderBy('orgao_nome')->get(),
            'fornecedores' => $fornecedor->where('fornecedor_status', 1)->orderBy('fornecedor_nome')->get(),
            'modalidades' => $modalidade->where('modalidade_status', 1)->orderBy('modalidade_nome')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Licitacao $licitacao)
    {
        $validator = Validator::make($request->all(), [
            'licitacao_fornecedor_id' => 'required',
            'licitacao_modalidade_id' => 'required',
            'licitacao_contrato_upload' => 'nullable|mimes:pdf|max:10000',
            'licitacao_numero' => 'required',
            'licitacao_representante_cpf' => 'nullable|cpf',
            'licitacao_data_inicio' => 'required|date_format:d/m/Y',
            'licitacao_data_termino' => 'required|date_format:d/m/Y'
        ], $licitacao->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if($request->hasFile('licitacao_contrato_upload')){
            $nome_documento = uniqid(date('HisYmd')).'.pdf';

            $request->file('licitacao_contrato_upload')->storeAs('contratos', $nome_documento, 'public');
            $licitacao->licitacao_contrato_upload = $nome_documento;
        }

        $licitacao->licitacao_orgao_id = $request->licitacao_orgao_id;
        $licitacao->licitacao_fornecedor_id = $request->licitacao_fornecedor_id;
        $licitacao->licitacao_modalidade_id = $request->licitacao_modalidade_id;
        $licitacao->licitacao_numero = $request->licitacao_numero;
        $licitacao->licitacao_representante_nome = $request->licitacao_representante_nome;
        $licitacao->licitacao_representante_cpf = $request->licitacao_representante_cpf;
        $licitacao->licitacao_representante_rg = $request->licitacao_representante_rg;
        $licitacao->licitacao_ata_numero_ano = $request->licitacao_ata_numero_ano;
        $licitacao->licitacao_data_inicio = converteData($request->licitacao_data_inicio);
        $licitacao->licitacao_data_termino = converteData($request->licitacao_data_termino);
        $licitacao->licitacao_status = $request->licitacao_status;
        $licitacao->updated_user_id = auth()->user()->id;
        $licitacao->save();

        if($licitacao){
            Log::gerar_log('atividades', 'Alteração de licitação '.$licitacao->licitacao_numero.', com ID #'.formatoId($licitacao->licitacao_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('licitacoes.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Licitacao $licitacao)
    {
        if(Solicitacao::where('solicitacao_licitacao_id', $licitacao->licitacao_id)->exists() or LicitacaoItem::where('li_licitacao_id', $licitacao->licitacao_id)->exists() or LicitacaoItemTemp::where('li_licitacao_id', $licitacao->licitacao_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('licitacoes.index');
        }

        if($licitacao->delete()){
            Log::gerar_log('atividades', 'Exclusão de licitação '.$licitacao->licitacao_numero.', com ID #'.formatoId($licitacao->licitacao_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('licitacoes.index');
    }

    public function excluir_copia(Licitacao $licitacao, $fonte)
    {
        if(Storage::delete('contratos/'.$licitacao->licitacao_contrato_upload)){
            $licitacao->licitacao_contrato_upload = null;
            $licitacao->save();
        }

        if($licitacao){
            alert()->success('Contrato excluído com sucesso.');
            toastr()->success('Contrato excluído com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao excluir contrato.', 'Opssss!');
        }

        return redirect()->route('licitacoes.'.$fonte, ['licitacao' => $licitacao->licitacao_id]);
    }

    public function download_model_import()
    {   
        return response()->download(storage_path('app/public/table_models_exports/itens_licitacao.xlsx'));
    }

    public function importForm(Licitacao $licitacao)
    {
        return view('licitacoes.import', [
            'licitacao' => $licitacao
        ]);
    }

    public function importSave(Request $request, Licitacao $licitacao)
    {
        $this->validate($request, [
            'select_file'  => 'required|mimes:xls,xlsx'
        ], [
            'select_file.required' => 'Selecione um arquivo para importação.',
            'select_file.mimes' => 'O arquivo selecionado deve ser um arquivo do tipo: xls, xlsx.'
        ]);

        $import = Excel::import(new ItensLicitacaoImport($licitacao), $request->select_file);

        if($import){
            alert()->success('Dados importados com sucesso.');
            toastr()->success('Dados importados com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao importar dados.', 'Opssss!');
        }

        return redirect()->route('licitacoes.import', ['licitacao' => $licitacao->licitacao_id]);
    }

    public function transferir(Licitacao $licitacao)
    {
        $temps = LicitacaoItemTemp::get();

        foreach($temps as $temp){
            $item = new LicitacaoItem();

            $item->li_licitacao_id = $temp->li_licitacao_id;
            $item->li_item = $temp->li_item;
            $item->li_objeto = $temp->li_objeto;
            $item->li_unidade = $temp->li_unidade;
            $item->li_marca = $temp->li_marca;
            $item->li_modelo = $temp->li_modelo;
            $item->li_quantidade = $temp->li_quantidade;
            $item->li_valor_unitario = $temp->li_valor_unitario;

            if($item->save()){
                $temp->delete();
            }
        }

        if($item){
            $item_temps = LicitacaoItemTemp::get();

            if(count($item_temps) == 0){
                \DB::select('ALTER TABLE licitacoes_itens_temp AUTO_INCREMENT = 1');
            }

            alert()->success('Dados tranferidos com sucesso.');
            toastr()->success('Dados tranferidos com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao transferir dados.', 'Opssss!');
        }

        return redirect()->route('licitacoes.import', ['licitacao' => $licitacao->licitacao_id]);
    }

    public function limpar_importacao(Licitacao $licitacao)
    {
        $temps = LicitacaoItemTemp::get();

        foreach($temps as $temp){
            $temp->delete();
        }

        if($temps){     
            \DB::select('ALTER TABLE licitacoes_itens_temp AUTO_INCREMENT = 1');

            alert()->success('Limpeza de dados com sucesso.');
            toastr()->success('Limpeza de dados com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao limpar dados.', 'Opssss!');
        }

        return redirect()->route('licitacoes.import', ['licitacao' => $licitacao->licitacao_id]);
    }

    public function export($tipo, Licitacao $licitacao) 
    {
        if($tipo == 'excel'){
            return Excel::download(new ItensLicitacaoExport, 'itens_licitacao_'.$licitacao->licitacao_id.'.xlsx');
        }elseif($tipo == 'csv'){
            return Excel::download(new ItensLicitacaoExport, 'itens_licitacao_'.$licitacao->licitacao_id.'.csv');
        }elseif($tipo == 'html'){
            return Excel::download(new ItensLicitacaoExport, 'itens_licitacao_'.$licitacao->licitacao_id.'.html');
        }elseif($tipo == 'pdf'){
            return Excel::download(new ItensLicitacaoExport, 'itens_licitacao_'.$licitacao->licitacao_id.'.pdf');
        }else{
            return Excel::download(new ItensLicitacaoExport, 'itens_licitacao_'.$licitacao->licitacao_id.'.xlsx');
        }
    }
}
