<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMailUser;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Notifications\Notificacao;
use DB;

use App\Models\Fornecedor;
use App\Models\Licitacao;
use App\Models\Solicitacao;
use App\Models\Processo;
use App\Models\User as Usuario;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Fornecedor $fornecedor, Licitacao $licitacao, Solicitacao $solicitacao, Processo $processo)
    {
        $solicitacoes_pendentes = $solicitacao
            ->when(auth()->user()->admin == '0', function($query){
                return $query->where('solicitacao_orgao_id', auth()->user()->orgao_id);
            })
            ->where('solicitacao_status', '1')
            ->count();

        $solicitacoes_andamento = $solicitacao
            ->when(auth()->user()->admin == '0', function($query){
                return $query->where('solicitacao_orgao_id', auth()->user()->orgao_id);
            })
            ->where('solicitacao_status', '2')
            ->count();

        $solicitacoes_processadas = $solicitacao
            ->when(auth()->user()->admin == '0', function($query){
                return $query->where('solicitacao_orgao_id', auth()->user()->orgao_id);
            })
            ->where('solicitacao_status', '3')
            ->count();

        $solicitacoes_encerradas = $solicitacao
            ->when(auth()->user()->admin == '0', function($query){
                return $query->where('solicitacao_orgao_id', auth()->user()->orgao_id);
            })
            ->where('solicitacao_status', '4')
            ->count();

        $solicitacoes = $solicitacao
            ->when(auth()->user()->admin == '0', function($query){
                return $query->where('solicitacao_orgao_id', auth()->user()->orgao_id);
            })
            ->get();

        $total_aquisicao = 0;
        $total_contratacao = 0;
        $total_convenio = 0;
        $total_licitado = 0;
        $total_nao_licitado = 0;
        foreach($solicitacoes as $solicitacao){
            if($solicitacao->solicitacao_tipo == '1'){
                $total_aquisicao++;
            }elseif($solicitacao->solicitacao_tipo == '2'){
                $total_contratacao++;
            }elseif($solicitacao->solicitacao_tipo == '3'){
                $total_convenio++;
            }

            if($solicitacao->solicitacao_licitado == 1){
                $total_licitado++;
            }else{
                $total_nao_licitado++;
            }
        }

        $tipo = [
            'aquisicao' => $total_aquisicao,
            'contratacao' => $total_contratacao,
            'convenio' => $total_convenio
        ];

        $licitacao = [
            'licitado' => $total_licitado,
            'nao_licitado' => $total_nao_licitado
        ];

        return view('home', [
            'solicitacoes_pendentes' => $solicitacoes_pendentes,
            'solicitacoes_andamento' => $solicitacoes_andamento,
            'solicitacoes_processadas' => $solicitacoes_processadas,
            'solicitacoes_encerradas' => $solicitacoes_encerradas,
            'tipo' => $tipo,
            'licitacao' => $licitacao
        ]);
    }

    public function pesquisar(Request $request, Solicitacao $solicitacao, Processo $processo)
    {
        if($request->tipo == 'solicitacao'){
            $solicitacao = $solicitacao->where('solicitacao_numero', $request->numero_solicitacao)->first();
            $processo = [];
        }else{
            $solicitacao = [];
            $processo = $processo->where('processo_numero', $request->numero_processo)->first();
        }

        
        return view('pesquisar', [
            'tipo' => $request->tipo,
            'solicitacao' => $solicitacao,
            'processo' => $processo
        ]);
    }

    public function buscar_processo(Processo $processo)
    {        
        return view('buscar_processo', [
            'processo' => $processo
        ]);
    }

    public function perfil_usuario()
    {
        return view('perfil_usuario');
    }

    public function mudar_senha_provisoria()
    {
        $this->middleware('auth');
        return view('mudar_senha_provisoria');
    }

    public function mudarSenha()
    {
        return view('mudar_senha');
    }

    public function senha_save(Request $request, Usuario $usuario, Hash $hash)
    {       
        $validator = Validator::make($request->all(), [
            'nova_senha' => 'required|between:5,8',
            'repetir_senha' => 'required|between:5,8|same:nova_senha',
            'senha_atual' => 'required'
        ], [
            'nova_senha.required' => 'O campo "Nova Senha" é obrigatório',
            'repetir_senha.required' => 'O campo "Repetir Senha" é obrigatório',
            'senha_atual.required' => 'O campo "Senha Atual" é obrigatório',
            'nova_senha.between' => 'A nova senha deve ter entre 5 e 8 caracteres.',
            'repetir_senha.between' => 'A repetir senha deve ter entre 5 e 8 caracteres.',
            'repetir_senha.same' => 'A repetir senha e nova senha devem corresponder.'
        ]);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(Hash::check($request->senha_atual, Auth()->user()->password)) {

            auth()->user()->password = bcrypt($request->nova_senha);
            auth()->user()->is_provisional = 0;

            if(auth()->user()->save()){
                // Mail::to(auth()->user()->email)
                //     ->send(new SendMailUser(auth()->user(), 'alteracao_senha'));
                
                auth()->user()->notify(new Notificacao([
                    'title' => 'Você alterou sua senha com sucesso!'
                ]));

                alert()->success('Senha alterada com sucesso.');
                toastr()->success('Senha alterada com sucesso.', 'Sucesso!');
            }else{
                toastr()->error('Erro ao alterar senha.', 'Opssss!');
            }
        }else{
            return redirect()->back()
                ->with('toast_error', 'A senha atual não correspondem!')
                ->withErrors(['senha_atual' => 'A senha atual não correspondem!'])
                ->withInput();
        }

        return redirect()->route('home');
    }

    public function logs_atividade_usuario()
    {
        return view('logs_atividade_usuario');
    }

    public function verifica_email()
    {
        return view('auth.verifica_email');
    }

    public function enviado_verificando_email(Request $request)
    {
        $token = Str::random(60);
        $email = $request->email ?? Auth::user()->email;

        if(DB::table('password_resets')->where('email', $email)->exists()){
            $data = DB::table('password_resets')->where('email', $email)->update([
                'token' => hash('sha256', $token),
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }else{
            $data = DB::table('password_resets')->insert([
                'email' => $email,
                'token' => hash('sha256', $token),
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }        

        $url = route('validar_verificando_email', ['email' => $email, 'token' => hash('sha256', $token)]);

        // $mail = Mail::to($email)
        //     ->send(new SendMailUser(Auth::user(), 'confirmacao_email', $url));

        return redirect()->route('verifica_email')->with('resent', true);
    }

    public function validar_verificando_email(Request $request)
    {
        if(DB::table('password_resets')->where('email', $request->email)->where('token', $request->token)->exists()){
            $user = Usuario::where('email', $request->email)->update([
                'email_verified_at' => date('Y-m-d H:i:s')
            ]);

            if($user){
                DB::table('password_resets')->where('email', $request->email)->where('token', $request->token)->delete();
            }           

            toastr()->success('E-mail verificado com sucesso.', 'Sucesso!');
            toastr()->success('Bem-vindo ao sistema Escolar!.', 'Sucesso!');
        }
        
        return redirect()->route('home');
    }

    public function biblioteca()
    {
        return view('biblioteca');
    }
}
