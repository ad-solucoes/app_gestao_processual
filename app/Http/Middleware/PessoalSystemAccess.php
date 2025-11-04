<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PessoalSystemAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // if(auth()->check() and !auth()->user()->pessoalSystemAccess){
        //     abort(403, 'Acesso negado, você não tem acesso a este módulo!');
        // }
        
        return $next($request);
    }
}
