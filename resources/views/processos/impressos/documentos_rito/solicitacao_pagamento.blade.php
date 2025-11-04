<span class="texto-paragrafo text-uppercase">Da {{ $processo->solicitacao->orgao->orgao_nome }}</span>
<span class="texto-paragrafo mb-25">Para SECRETARIA MUNICIPAL DE FINANÇAS</span>

<?php
if($processo->processo_tipo_documento_pagamento == '1'){
	$documento_pagamento = 'Nota Fiscal nº '.$processo->processo_numero_documento_pagamento;
}elseif($processo->processo_tipo_documento_pagamento == '2'){
	$documento_pagamento = 'Nota Fiscal de Serviço nº '.$processo->processo_numero_documento_pagamento;
}elseif($processo->processo_tipo_documento_pagamento == '2'){
	$documento_pagamento = 'Fatura do período '.$processo->processo_numero_documento_pagamento;
}elseif($processo->processo_tipo_documento_pagamento == '4'){
	$documento_pagamento = 'Folha de Pagamento de competência '.$processo->processo_numero_documento_pagamento;
}
?>

<span class="texto-paragrafo">Venho por meio desta solicitar pagamento da {{ $documento_pagamento }}, referente a(ao) {{ $processo->solicitacao->solicitacao_objeto }}.</span>

<span class="texto-paragrafo text-center font-bold" style="margin-top: 125px;">{{ $processo->solicitacao->orgao->orgao_gestor_nome }}</span>
<span class="texto-paragrafo text-center">- {{ $processo->solicitacao->orgao->orgao_funcao }} -</span>
<small class="texto-paragrafo text-center">@if($processo->solicitacao->orgao->orgao_portaria_numero != '')[ Portaria nº {{ $processo->solicitacao->orgao->orgao_portaria_numero }} ]@endif</small>
