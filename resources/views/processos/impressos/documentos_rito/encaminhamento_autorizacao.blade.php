<span class="texto-paragrafo">Da SECRETARIA MUNICIPAL DE FINANÇAS</span>
<span class="texto-paragrafo mb-25 text-uppercase">Para {{ $processo->solicitacao->orgao->orgao_nome }}</span>

<span class="texto-paragrafo">Siga os autos a(ao) {{ $processo->solicitacao->orgao->orgao_nome }} para providencias cabiveis a cerca da contratação.</span>

<span class="texto-paragrafo text-center font-bold" style="margin-top: 125px;">{{ $orgao->orgao_gestor_nome }}</span>
<span class="texto-paragrafo text-center">- {{ $orgao->orgao_funcao }} -</span>
<small class="texto-paragrafo text-center">@if($orgao->orgao_portaria_numero != '')[ Portaria nº {{ $orgao->orgao_portaria_numero }} ]@endif</small>
