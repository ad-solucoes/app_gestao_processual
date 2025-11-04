<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'email' => 'required',
        ], [
            'email.required' => 'O campo "E-mail" é obrigatório',
            'email.email' => 'Este e-mail não é um e-mail válido',
            'password.required' => 'O campo "Senha" é obrigatório'
        ]);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'status' => 1
        ];

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // Desconecta o usuário de outros dispositivos
            Auth::logoutOtherDevices($request->password);

            // Registra o último login do usuário no sistema
            Auth::user()->update([
                'last_login_at' => Carbon::now(),
                'last_login_ip' => $request->getClientIp()
            ]);

            Auth::user()->registerAccess();

            if(periodoDia() == 'madrugada'){
                $periodo = 'boa madrugada!';
            }elseif(periodoDia() == 'manha'){
                $periodo = 'bom dia!';
            }elseif(periodoDia() == 'tarde'){
                $periodo = 'boa tarde!';
            }elseif(periodoDia() == 'noite'){
                $periodo = 'boa noite!';
            }else{
                $periodo = '';
            }

            alert()->success('Olá '.nomeSobrenome(Auth::user()->name).', '.$periodo, 'Bem-vindo ao Gestão Processual | BSA!');

            return redirect()->route('home');
        }

        return redirect()->back()
            ->with('toast_error', 'As credenciais fornecidas não correspondem aos nossos registros.')
            ->withErrors([
                'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
            ])
            ->withInput();;
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
