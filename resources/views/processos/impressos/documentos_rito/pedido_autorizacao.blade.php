<span class="texto-paragrafo">Da SECRETARIA MUNICIPAL DE FINANÇAS</span>
<span class="texto-paragrafo mb-25">Para GABINETE DA PREFEITA</span>

<span class="texto-paragrafo">- ÓRGÃO: <b>{{ formatoId($processo->solicitacao->orgao->orgao_id, 2) }} - {{ $processo->solicitacao->orgao->orgao_nome }}</b></span>
<span class="texto-paragrafo">- UNIDADE ORÇAMENTÁRIA: <b>{{ $processo->unidade_orcamentaria->unidade_orcamentaria_codigo ?? '' }} - {{ $processo->unidade_orcamentaria->unidade_orcamentaria_nome ?? '' }}</b></span>
<span class="texto-paragrafo">- PROJETO/ATIVIDADE: <b>{{ $processo->projeto_atividade->projeto_atividade_codigo ?? '' }} - {{ $processo->projeto_atividade->projeto_atividade_nome ?? '' }}</b></span>
<span class="texto-paragrafo">- ELEMENTO DE DESPESA: <b>{{ $processo->elemento_despesa->elemento_despesa_codigo ?? '' }} - {{ $processo->elemento_despesa->elemento_despesa_nome ?? '' }}</b></span>
<span class="texto-paragrafo">- SUBELEMENTO: <b>{{ $processo->subelemento_despesa->subelemento_despesa_codigo ?? '' }} - {{ $processo->subelemento_despesa->subelemento_despesa_nome ?? '' }}</b></span>
<span class="texto-paragrafo mb-25">- PROGRAMA: <b>{{ $processo->programa->programa_codigo ?? '' }} - {{ $processo->programa->programa_nome ?? '' }}</b></span>

<span class="texto-paragrafo">Evolua os autos ao gabinte da prefeita  para autorização de empenho e execução do serviço.</span>

<span class="texto-paragrafo text-center font-bold" style="margin-top: 125px;">{{ $orgao->orgao_gestor_nome }}</span>
<span class="texto-paragrafo text-center">- {{ $orgao->orgao_funcao }} -</span>
<small class="texto-paragrafo text-center">@if($orgao->orgao_portaria_numero != '')[ Portaria nº {{ $orgao->orgao_portaria_numero }} ]@endif</small>
