<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\Assunto;
use App\Policies\AssuntoPolicy;
use App\Models\UnidadeOrcamentaria;
use App\Policies\UnidadeOrcamentariaPolicy;
use App\Models\ProjetoAtividade;
use App\Policies\ProjetoAtividadePolicy;
use App\Models\Programa;
use App\Policies\ProgramaPolicy;
use App\Models\EnderecoEntrega;
use App\Policies\EnderecoEntregaPolicy;
use App\Models\FonteRecurso;
use App\Policies\FonteRecursoPolicy;
use App\Models\Solicitacao;
use App\Policies\SolicitacaoPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Assunto::class => AssuntoPolicy::class,
        UnidadeOrcamentaria::class => UnidadeOrcamentariaPolicy::class,
        ProjetoAtividade::class => ProjetoAtividadePolicy::class,
        Programa::class => ProgramaPolicy::class,
        EnderecoEntrega::class => EnderecoEntregaPolicy::class,
        FonteRecurso::class => FonteRecursoPolicy::class,
        Solicitacao::class => SolicitacaoPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability) {
            if ($user->admin == 1) {
                return true;
            }
        });
    }
}
