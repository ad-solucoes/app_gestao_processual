<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;
use App\Notifications\Notificacao;

use App\Models\User as Usuario;
use App\Models\Orgao;
use App\Models\Log as LogModel;
use Spatie\Permission\Models\Role as Perfil;

class UsuarioController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Usuario|Adicionar Usuario|Exibir Usuario|Editar Usuario|Deletar Usuario', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Usuario', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Usuario', ['only' => ['show']]);
        $this->middleware('permission:Editar Usuario', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Usuario', ['only' => ['destroy']]);
        $this->middleware('permission:Gerenciar Perfil', ['only' => ['perfis', 'perfisSync']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Usuario $usuario)
    {
        $usuarios = $usuario->get();

        return view('usuarios.index', [
            'usuarios' => $usuarios
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('usuarios.create', [
            'perfis' => Perfil::orderBy('name', 'asc')->get(),
            'orgaos' => Orgao::where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome', 'asc')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Usuario $usuario)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'admin' => 'required',
            'orgao_id' => 'required_if:admin,0'
        ], $usuario->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $senha = gerarSenha(8, false, false, true, false);

        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->contato = $request->contato;
        $usuario->password = bcrypt($senha);
        $usuario->password_provisional = $senha;
        $usuario->admin = $request->admin;
        $usuario->orgao_id = $request->admin == 0 ? $request->orgao_id : 1;
        $usuario->save();

        if($usuario){
            if($request->admin == 0){
                $usuario->syncRoles('Unidade Requisitante');
            }          

            Log::gerar_log('atividades', 'Cadastro de usuário '.$usuario->name.', com ID #'.formatoId($usuario->usuario_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('usuarios.show', ['usuario' => $usuario->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  Usuario $usuario
     * @return \Illuminate\Http\Response
     */
    public function show(Usuario $usuario)
    {
        return view('usuarios.show', [
            'usuario' => $usuario
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  Usuario $usuario
     * @return \Illuminate\Http\Response
     */
    public function edit(Usuario $usuario)
    {
        return view('usuarios.edit', [
            'usuario' => $usuario,
            'orgaos' => Orgao::where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome', 'asc')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  Usuario $usuario
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Usuario $usuario)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$usuario->id.',id',
            'admin' => 'required',
            'orgao_id' => 'required_if:admin,0'
        ], $usuario->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->contato = $request->contato;
        $usuario->admin = $request->admin;
        $usuario->orgao_id = $request->admin == 0 ? $request->orgao_id : 1;
        $usuario->save();

        if($usuario){
            if($request->admin == 0){
                $usuario->syncRoles('Unidade Requisitante');
            }else{
                $usuario->syncRoles(null);
            }

            Log::gerar_log('atividades', 'Alteração de usuário '.$usuario->name.', com ID #'.formatoId($usuario->usuario_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('usuarios.show', ['usuario' => $usuario->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  Usuario $usuario
     * @return \Illuminate\Http\Response
     */
    public function destroy(Usuario $usuario)
    {
        if(LogModel::where('log_usuario_id', $usuario->id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('usuarios.index');
        }

        if($usuario->delete()){
            Log::gerar_log('atividades', 'Exclusão de usuario '.$usuario->name.', com ID #'.formatoId($usuario->id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('usuarios.index');
    }

    public function resetar(Usuario $usuario)
    {
        $senha = gerarSenha(8, false, false, true, false);

        $usuario->password = bcrypt($senha);
        $usuario->is_provisional = 1;
        $usuario->password_provisional = $senha;
        $usuario->save();

        if($usuario){
            Log::gerar_log('atividades', 'Senha resetada de usuário '.$usuario->name.', com ID #'.formatoId($usuario->usuario_id, 6).' com sucesso');

            $usuario->notify(new Notificacao([
                'title' => 'Sua senha foi resetada com sucesso!'
            ]));

            alert()->success('Resete atualizado com sucesso.');
            toastr()->success('Resete atualizado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao resetar senha.', 'Opssss!');
        }

        return redirect()->route('usuarios.show', ['usuario' => $usuario->id]);
    }

    public function enviar_senha(Usuario $usuario)
    {
        $senha = $usuario->password_provisional;

        /* Enviando e-mail para o usuário */
        $usuario->notify(new NotificaUser($usuario, 'enviar_senha_provisoria'));

        if($usuario->last_login_at == NULL){
            // Mail::to($usuario->email)
            //     ->send(new SendMailUser($usuario, 'primeiro_acesso', url('/')));
        }else{
            // Mail::to($usuario->email)
            //     ->send(new SendMailUser($usuario, 'primeiro_acesso', url('/')));
        }

        if($usuario){
            Log::gerar_log('atividades', 'Envio da senha provisória do usuario '.$usuario->name.', com ID #'.formatoId($usuario->id, 6).' com sucesso');
            alert()->success('Resete atualizado com sucesso.');
            toastr()->success('Resete atualizado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao enviar senha.', 'Opssss!');
        }

        return redirect()->route('usuarios.show', ['usuario' => $usuario->id]);
    }

    public function enviar_whatsapp(Usuario $usuario)
    {
        $texto = "*Acesso ao Sistema ".config('app.name')."*\n\n";
        $texto .= "Olá {$usuario->name}, seja bem-vindo!!!\n\n";
        $texto .= "- Seu Login: *{$usuario->email}*\n";
        $texto .= "- Sua Senha: *{$usuario->password_provisional}* (Provisória)\n\n";
        $texto .= "Acesse ".url('/')."\n\n";
        $texto .= "_Lembrando que no primeiro acesso será necessário a mudança para uma senha de sua preferência, pois a senha acima é provisória, criada automaticamente pelo sistema._";

        $contato = preg_replace("/[^0-9]/", "", $usuario->contato);
        return redirect()->away('https://api.whatsapp.com/send?phone=55'.$contato.'&text='.htmlentities(urlencode($texto)));
    }

    public function perfis(Usuario $usuario)
    {
        $perfis = Perfil::all();

        foreach ($perfis as $perfil) {
            if($usuario->hasRole($perfil->name)){
                $perfil->can = true;
            }else{
                $perfil->can = false;
            }
        }

        return view('usuarios.perfis', [
            'usuario' => $usuario,
            'perfis' => $perfis
        ]);
    }

    public function perfisSync(Request $request, Usuario $usuario)
    {
        $perfisRequest = $request->except(['_token', '_method']);

        foreach ($perfisRequest as $key => $value) {
            $perfis[] = Perfil::where('id', $key)->first();
        }

        if(!empty($perfis)){
            $usuario->syncRoles($perfis);
        }else{
            $usuario->syncRoles(null);
        }

        $perfil_selecionados = '';
        $ordem = 1;
        foreach ($usuario->roles as $key => $value) {
            $perfil_selecionados .= $value->name;

            if($ordem < count($usuario->roles)){
                $perfil_selecionados .= ', ';
            }else{
                $perfil_selecionados .= '';
            }

            $ordem++;
        }

        Log::gerar_log('atividades', "Perfis atualizados: {$perfil_selecionados} | Usuário: {$usuario->name}");
        alert()->success('Atualização de perfil(s) com sucesso!');
        toastr()->success('Atualização de perfil(s) com sucesso!', 'Sucesso!');

        return redirect()->route('usuarios.perfis', ['usuario' => $usuario->id]);
    }
}
