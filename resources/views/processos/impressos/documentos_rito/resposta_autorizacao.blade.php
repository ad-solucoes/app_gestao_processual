<span class="texto-paragrafo">Do GABINETE DA PREFEITA</span>
<span class="texto-paragrafo mb-25">Para SECRETARIA MUNICIPAL DE FINANÇAS</span>

<span class="texto-paragrafo mb-25">A Prefeita Municipal da Barra de Santo Antonio no uso de suas atribuições legais, e na conformidade do Art. 38 da Lei nº 8.666/93 de 21.06.93.</span>

<span class="texto-paragrafo mb-25 font-bold">AUTORIZA:</span>

<span class="texto-paragrafo mb-25">A contratação/aquisição, conforme artigo 24, Inciso IV, da Lei Federal de Licitações nº 8.666/93 e suas alterações, artigo 4º da Lei Federal nº 13.979/2020,  para o OBJETO a seguir especificado conforme os dados adiante com o objetivo de instruir processo.</span>

<span class="texto-paragrafo mb-25">01.Objeto: <b>{{ $processo->solicitacao->solicitacao_objeto }}.</b></span>

<span class="texto-paragrafo">Retorne os autos a secretraia de finanças para empenho.</span>

<span class="texto-paragrafo text-center font-bold" style="margin-top: 125px;">{{ $orgao->orgao_gestor_nome }}</span>
<span class="texto-paragrafo text-center">- {{ $orgao->orgao_funcao }} -</span>
<small class="texto-paragrafo text-center">@if($orgao->orgao_portaria_numero != '')[ Portaria nº {{ $orgao->orgao_portaria_numero }} ]@endif</small>

