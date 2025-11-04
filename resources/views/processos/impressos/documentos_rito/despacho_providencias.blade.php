<span class="texto-paragrafo">Do GABINETE DA PREFEITA</span>
<span class="texto-paragrafo mb-25">Para SETOR DE COMPRAS</span>

<span class="texto-paragrafo mb-25 text-center font-bold font-size-18">DESPACHO</span>

<span class="texto-paragrafo mb-25">A Prefeita Municipal da Barra de Santo Antonio no uso de suas atribuições legais, e na conformidade do Art. 38 da Lei nº 8.666/93 de 21.06.93.</span>

<span class="texto-paragrafo mb-25 font-bold">AUTORIZA:</span>
@if($processo->solicitacao->solicitacao_licitado == 1)
<span class="texto-paragrafo">A liberação do objeto/contração para providencias cabiveis.</span>
@else
<span class="texto-paragrafo">A abertura do Processo Administrativo para DISPENSA DE LICITAÇÃO, conforme artigo 24, Inciso IV, da Lei Federal de Licitações nº 8.666/93 e suas alterações, artigo 4º da Lei Federal nº 13.979/2020 e Decreto Municipal nº 026/2020, para o OBJETO a seguir especificado conforme os dados adiante com o objetivo de instruir processo.</span>
@endif

<span class="texto-paragrafo text-center font-bold" style="margin-top: 125px;">{{ $orgao->orgao_gestor_nome }}</span>
<span class="texto-paragrafo text-center">- {{ $orgao->orgao_funcao }} -</span>
<small class="texto-paragrafo text-center">@if($orgao->orgao_portaria_numero != '')[ Portaria nº {{ $orgao->orgao_portaria_numero }} ]@endif</small>

