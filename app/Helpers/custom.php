<?php

use App\Models\Processo;
use App\Models\Solicitacao;
use App\Models\Orgao;
use App\Models\EnderecoEntrega;

function configuracoes()
{
	return [
		'mostrar_limite_eventos_inicio' => 3,
		'email_suporte' => ''
	];
}

function padrao($tipo)
{
	switch ($tipo) {
		case 'endereco_entrega':
			$endereco_entrega = EnderecoEntrega::where('endereco_entrega_padrao', 1)->first();
			return $endereco_entrega->endereco_entrega_nome ?? null;
			break;
		
		default:
			// code...
			break;
	}
}

function periodoDia()
{
	$horario = date('H:i:s');
	$periodo = '';

	if($horario > '00:00:00' and $horario < '06:00:00'){
		$periodo = 'madrugada';
	}elseif($horario > '06:00:00' and $horario < '12:00:00'){
		$periodo = 'manha';
	}elseif($horario > '12:00:00' and $horario < '18:00:00'){
		$periodo = 'tarde';
	}elseif($horario > '18:00:00' and $horario < '00:00:00'){
		$periodo = 'noite';
	}

	return $periodo;
}

function totalSolicitacoesMensal($mes, $exercicio)
{
    $solicitacoes = Solicitacao::whereMonth('solicitacao_data', $mes)
        ->whereYear('solicitacao_data', $exercicio)
        ->get();

    $total = 0;
    foreach ($solicitacoes as $key => $value) {
        $total++;
    }

    return $total;
}

function tempoCorrido($time){
	date_default_timezone_set('America/Recife');

	$now = strtotime(date('m/d/Y H:i:s', time()+3));
	$time = strtotime($time);
	$diff = $now - $time;

	$seconds = $diff;
	$minutes = round($diff / 60);
	$hours = round($diff / 3600);
	$days = round($diff / 86400);
	$weeks = round($diff / 604800);
	$months = round($diff / 2419200);
	$years = round($diff / 29030400);

	if ($seconds <= 60) return"alguns segundos atrás";
	else if ($minutes <= 60) return $minutes==1 ?'1 minuto atrás':$minutes.' minutos atrás';
	else if ($hours <= 24) return $hours==1 ?'1 hora atrás':$hours.' horas atrás';
	else if ($days <= 7) return $days==1 ?'1 dia atras':$days.' dias atrás';
	else if ($weeks <= 4) return $weeks==1 ?'1 semana atrás':$weeks.' semanas atrás';
	else if ($months <= 12) return $months == 1 ?'1 mês atrás':$months.' meses atrás';
	else return $years == 1 ? 'um ano atrás':$years.' anos atrás';
}

function totalProcessosMensal($mes, $exercicio)
{
    $processos = Processo::whereMonth('processo_data', $mes)
        ->whereYear('processo_data', $exercicio)
        ->get();

    $total = 0;
    foreach ($processos as $key => $value) {
        $total++;
    }

    return $total;
}

function validateDate($date, $format = 'Y-m-d H:i:s')
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) == $date;
}

function numeroProcesso($orgao_id, $data = false){
	$processo = new Processo();

	if($data){
		$dt = explode('-', $data);

	    $agora = $data;
	    $ano = $dt[0];
	    $mes = $dt[1];
	    $dia = $dt[2];
	}else{
		date_default_timezone_set('America/Sao_Paulo');

	    $agora = date('Y-m-d',time()+3);
	    $ano = date('Y',time()+3);
	    $mes = date('m',time()+3);
	    $dia = date('d',time()+3);
	}

    $numeroProcesso = $ano.''.$mes.''.$dia;

    $verifica = $processo
    	->join('solicitacoes', 'processos.processo_solicitacao_id', '=', 'solicitacoes.solicitacao_id')
    	->where('solicitacao_orgao_id', $orgao_id)
    	->where('processo_data', $agora)
    	->orderBy('processo_id', 'desc')
    	->limit(1)
    	->first();

    if($verifica){
    	return $numeroProcesso.''.formatoId(substr($verifica->processo_numero, 8, 3) + 1, 3).'-'.formatoId($orgao_id, 2);
    }else{
    	return $numeroProcesso.''.formatoId(1, 3).'-'.formatoId($orgao_id, 2);
    }
}

function numeroSolicitacao($orgao_id, $data = false){
	$solicitacao = new Solicitacao();
	$orgao = new Orgao();

	if($data){
		$dt = explode('-', $data);

	    $agora = $data;
	    $ano = $dt[0];
	}else{
		date_default_timezone_set('America/Sao_Paulo');

	    $agora = date('Y-m-d',time()+3);
	    $ano = date('Y',time()+3);
	}

    $numeroSolicitacao = $ano.''.formatoId($orgao_id, 2);

    $verifica = $solicitacao
    	->where('solicitacao_orgao_id', $orgao_id)
    	->where('solicitacao_data', $agora)
    	->orderBy('solicitacao_id', 'desc')
    	->limit(1)
    	->first();

    if($verifica){
    	return $numeroSolicitacao.''.formatoId(substr($verifica->solicitacao_numero, 6, 4) + 1, 4);
    }else{
    	return $numeroSolicitacao.''.formatoId(1, 4);
    }
}

function get_cliente_ip() {
	$ipaddress = '';
	if(isset($_SERVER['HTTP_CLIENT_IP']))
		$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
	else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
		$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
	else if(isset($_SERVER['HTTP_X_FORWARDED']))
		$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
	else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
		$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
	else if(isset($_SERVER['HTTP_FORWARDED']))
		$ipaddress = $_SERVER['HTTP_FORWARDED'];
	else if(isset($_SERVER['REMOTE_ADDR']))
		$ipaddress = $_SERVER['REMOTE_ADDR'];
	else
		$ipaddress = 'UNKNOWN';

	return $ipaddress;
}

function contaVinculadaAutomatica()
{
    $faturamento = new Faturamento();

    $verifica = $faturamento->where('faturamento_conta_vinculada', '!=', null)->orderBy('faturamento_id', 'desc')->limit(1)->first();

    if($verifica){
        return $verifica->faturamento_conta_vinculada + 1;
    }else{
        return 1;
    }
}

function exercicio_atual(){
	$exercicio = \DB::table('exercicios')->where('exercicio_atual', 1)->first();

	if($exercicio){
		return $exercicio->exercicio_id;
	}

    return false;
}

function diaSemana($data){
	
	return utf8_encode(strftime('%A', strtotime($data)));
}

function novaData($dataInicio, $dias, $dia_fixo = false)
{	
    $dia_data_inicio = explode('/', $dataInicio);

	if($dataInicio != ''){
		$data_inicio = converteData($dataInicio);
		$nova_data = date('d/m/Y', strtotime('+'.$dias.' days', strtotime($data_inicio)));
	}else{
		$nova_data = '';
	}

    if($dia_fixo){
        $dia_novo = explode('/', $nova_data);
        $nova_data = $dia_data_inicio[0].'/'.$dia_novo[1].'/'.$dia_novo[2];
    }
	
	return $nova_data;
}

function ValidaData($data){
	$data = explode("/","$data"); // fatia a string $dat em pedados, usando / como referência
	$d = $data[0];
	$m = $data[1];
	$y = $data[2];

	// verifica se a data é válida!
	// 1 = true (válida)
	// 0 = false (inválida)
	return $res = checkdate($m,$d,$y);
}

function formatoId($id, $campo){
    $formatoId = str_pad($id, $campo, '0', STR_PAD_LEFT);
    return $formatoId;
}

function diaAtrasado($d1, $d2){
	$data_inicial = $d1;
	$data_final = $d2;

	// Calcula a diferença em segundos entre as datas
	$diferenca = strtotime($data_final) - strtotime($data_inicial);

	//Calcula a diferença em dias
	$dias = floor($diferenca / (60 * 60 * 24));

	return $dias;
}

//Convertendo o formato da data para d/m/Y
function formatoDataCompleta($data)
{
	if($data){
		$data = explode("-", $data);
    	return $data[2].'/'.$data[1].'/'.$data[0];
	}            
}

function mostrarDia($data)
{
    if($data){
        $data = explode("/", $data);
        return $data[0];
    }            
}

//Convertendo o formato da data para d/m/Y
function formatoDataHoraCompleta($data)
{
	if($data){
		$dataHora = explode(" ", $data);
		$data = explode("-", $dataHora[0]);
    	return $data[2].'/'.$data[1].'/'.$data[0].' '.$dataHora[1];
	}            
}

//Convertendo o formato da data para d/m/Y
function formatoData($data){
	if($data){
		$data = explode("-", $data);
    	return $data[2].'/'.$data[1].'/'.$data[0];
	}            
}
function formatoDia($data){
	if($data){
		$data = explode("-", $data);
    	return $data[2];
	}            
}

//Convertendo o formato da data para Y-m-d
function converteData($data){
    $datatime = \DateTime::createFromFormat('d/m/Y', $data);
    return $datatime->format('Y-m-d');      
}

// function dataExtenso($data){
// 	setlocale(LC_TIME, 'portuguese');
// 	date_default_timezone_set('America/Recife');

// 	return strftime("%d de %B de %Y", strtotime($data));
// }

function dataExtenso($data) {
    // Verificar se a extensão 'intl' está habilitada
    if (!extension_loaded('intl')) {
        return "A extensão 'intl' do PHP não está habilitada.";
    }

    // Verificar se a data está no formato correto
    if (!strtotime($data)) {
        return "Formato de data inválido.";
    }

    // Configurar o timezone para America/Recife
    date_default_timezone_set('America/Recife');

    // Criar um objeto Carbon com a data fornecida
    $carbonDate = \Carbon\Carbon::parse($data);

    // Definir localidade para português do Brasil
    setlocale(LC_TIME, 'pt_BR');

    // Retornar a data formatada por extenso
    return $carbonDate->isoFormat('DD [de] MMMM [de] YYYY');
}

function dataExtensoCompleta($data){
	setlocale(LC_ALL, NULL);
	setlocale(LC_ALL, 'pt_BR');  
	return utf8_encode(strftime('%d', strtotime($data)).' de '.ucwords(strftime('%B', strtotime($data))).' de '.strftime('%Y', strtotime($data))).', às '.date('H:i:s', strtotime($data));;
}

function nomeMes($mes){
	switch ($mes) {
		case '01': $mes = 'Janeiro'; break;
		case '02': $mes = 'Fevereiro'; break;
		case '03': $mes = 'Março'; break;
		case '04': $mes = 'Abril'; break;
		case '05': $mes = 'Maio'; break;
		case '06': $mes = 'Junho'; break;
		case '07': $mes = 'Julho'; break;
		case '08': $mes = 'Agosto'; break;
		case '09': $mes = 'Setembro'; break;
		case '10': $mes = 'Outubro'; break;
		case '11': $mes = 'Novembro'; break;
		case '12': $mes = 'Dezembro'; break;
	}

	return $mes;
}

function idadeAtual($data){
    date_default_timezone_set('America/Sao_Paulo');
    $agora = date('Y-m-d',time()+3);

    $dataInicialConv = date('Y-m-d H:i:s', strtotime($data));
    $dataFinalConv = $agora;
    $inicio = date('d/m/Y H:i:s', strtotime($dataInicialConv));
    $fim = date('d/m/Y H:i:s', strtotime($dataFinalConv));

    $inicio = DateTime::createFromFormat('d/m/Y H:i:s', $inicio);
    $fim = DateTime::createFromFormat('d/m/Y H:i:s', $fim);
    $intervalo = $inicio->diff($fim);

    return $intervalo->format('%Y');    
}

function primeiroNome($string){
	if(!empty($string)){
		$string = htmlentities($string);

		$partes = explode(' ', $string);
		$primeiroNome = array_shift($partes);
		$ultimoNome = array_pop($partes);

		$string = $primeiroNome;
	}

	return $string;
}

function nomeSobrenome($string){
	if(!empty($string)){
		$string = htmlentities($string);

		$partes = explode(' ', $string);
		$primeiroNome = array_shift($partes);
		$ultimoNome = array_pop($partes);

		$string = $primeiroNome.' '.$ultimoNome;
	}

	return $string;
}

function removeAcentos($string){
	if(!empty($string)){
		$string = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
		$string = preg_replace('/[~`\'^]/', null, $string);
	}

	return $string;
}

function abreviaNome(){
	if(!empty($this->dado['valor'])){
		$string = $this->dado['valor'];

		$pattern = '/ de | do | dos | da | das | e /i';
		$string = preg_replace($pattern,' ',$string);
		$string = explode(' ', trim($string));

		$nomes_meio = ' ';
		echo count($string);
		if(count($string) > 2){
			echo 'é maior';
			for($x = 1; $x < count($string) - 1; $x++){
				$nomes_meio .= $string[$x][0].'. ';
			}
		}

		$this->dado['valor'] = array_shift($string).$nomes_meio.array_pop($string);
	}

	return $this;
}

function tratar_nome($nome){
	if(!empty($nome)){
		$string = htmlentities($nome);

		$string = strtolower($string); // Converter o string todo para minúsculo
	    $string = explode(" ", $string); // Separa o string por espaços
	    $saida = '';

	    $contador = 1;
	    for ($i=0; $i < count($string); $i++) {
	        // Tratar cada palavra do string
	    	if ($string[$i] == "de" or $string[$i] == "da" or $string[$i] == "das" or $string[$i] == "e" or $string[$i] == "dos" or $string[$i] == "do") {
	            $saida .= $string[$i].' '; // Se a palavra estiver dentro das complementares mostrar toda em minúsculo
	        }else {
	            if(count($string) - 1 == $contador){
	        		$saida .= ucfirst($string[$i]); // Se for um nome, mostrar a primeira letra maiúscula
	        		$contador = 1;
	        	}else{
	        		$saida .= ucfirst($string[$i]).' '; // Se for um nome, mostrar a primeira letra maiúscula
	        		$contador++;
	        	} 
	        }
	    }

	    return trim($saida);
	}else{
		return trim($saida);
	}
}

function tratarNome($nome) {
	$saida = '';
	
    $nome = strtolower($nome); // Converter o nome todo para minúsculo
    $nome = explode(" ", $nome); // Separa o nome por espaços

    $contador = 1;
    for ($i=0; $i < count($nome); $i++) {

        // Tratar cada palavra do nome
        if ($nome[$i] == "de" or $nome[$i] == "da" or $nome[$i] == "e" or $nome[$i] == "dos" or $nome[$i] == "do") {
            $saida .= $nome[$i].' '; // Se a palavra estiver dentro das complementares mostrar toda em minúsculo
        }else {
        	if(count($nome) - 1 == $contador){
        		$saida .= ucfirst($nome[$i]); // Se for um nome, mostrar a primeira letra maiúscula
        		$contador = 1;
        	}else{
        		$saida .= ucfirst($nome[$i]).' '; // Se for um nome, mostrar a primeira letra maiúscula
        		$contador++;
        	} 
        }
    }

    return $saida;
}

function nomePessoaParte($nomePassado, $numeroParte){
	$nome = str_replace([' dos ', ' de ', ' da ', ' e '], ' ', $nomePassado);
	$nome = explode(' ', $nome);

	if($numeroParte > count($nome)){
		$numeroParte = count($nome);
	}

	$nomeRetorno = '';

	for ($i=0; $i < $numeroParte; $i++) { 
		$nomeRetorno .= $nome[$i].' ';
	}

	return rtrim($nomeRetorno);
}

function saldo_produto_entrada($produto){
	
	//Busca entrada
	$qtdes_entrada = DB::table('farm_entradas_item')->where('entrada_item_id', $produto)->get();
	$produto_qtde_entrada = 0;
	foreach ($qtdes_entrada as $qtde) {
		$produto_qtde_entrada += $qtde->entrada_item_quantidade;
	}

	//Busca saída
	$qtdes_saida = DB::table('farm_saidas_item')->where('saida_item_entrada_item_id', $produto)->get();
	$produto_qtde_saida = 0;
	foreach ($qtdes_saida as $qtde) {
		$produto_qtde_saida += $qtde->saida_item_quantidade;
	}

	return $produto_qtde_entrada - $produto_qtde_saida;
}


function formatoValor($valor){
	return number_format($valor,2,",",".");
}

function converteValor($valor) {
	$source = array('.', ',');
	$replace = array('', '.');
	$valor = str_replace($source, $replace, $valor); //remove os pontos e substitui a virgula pelo ponto
	return $valor; //retorna o valor formatado para gravar no banco
}

function numeroExtenso($valor = 0, $maiusculas = false) {

	$singular = array("", "", "mil", "milhão", "bilhão", "trilhão", "quatrilhão");
	$plural = array("", "", "mil", "milhões", "bilhões", "trilhões",
		"quatrilhões");

	$c = array("", "cem", "duzentos", "trezentos", "quatrocentos",
		"quinhentos", "seiscentos", "setecentos", "oitocentos", "novecentos");
	$d = array("", "dez", "vinte", "trinta", "quarenta", "cinquenta",
		"sessenta", "setenta", "oitenta", "noventa");
	$d10 = array("dez", "onze", "doze", "treze", "quatorze", "quinze",
		"dezesseis", "dezesete", "dezoito", "dezenove");
	$u = array("", "um", "dois", "três", "quatro", "cinco", "seis",
		"sete", "oito", "nove");

	$z = 0;
	$rt = "";

	$valor = number_format($valor, 2, ".", ".");
	$inteiro = explode(".", $valor);
	for($i=0;$i<count($inteiro);$i++)
		for($ii=strlen($inteiro[$i]);$ii<3;$ii++)
			$inteiro[$i] = "0".$inteiro[$i];

		$fim = count($inteiro) - ($inteiro[count($inteiro)-1] > 0 ? 1 : 2);
		for ($i=0;$i<count($inteiro);$i++) {
			$valor = $inteiro[$i];
			$rc = (($valor > 100) && ($valor < 200)) ? "cento" : $c[$valor[0]];
			$rd = ($valor[1] < 2) ? "" : $d[$valor[1]];
			$ru = ($valor > 0) ? (($valor[1] == 1) ? $d10[$valor[2]] : $u[$valor[2]]) : "";

			$r = $rc.(($rc && ($rd || $ru)) ? " e " : "").$rd.(($rd &&
				$ru) ? " e " : "").$ru;
			$t = count($inteiro)-1-$i;
			$r .= $r ? " ".($valor > 1 ? $plural[$t] : $singular[$t]) : "";
			if ($valor == "000")$z++; elseif ($z > 0) $z--;
			if (($t==1) && ($z>0) && ($inteiro[0] > 0)) $r .= (($z>1) ? " de " : " ").$plural[$t];
			if ($r) $rt = $rt . ((($i > 0) && ($i <= $fim) &&
				($inteiro[0] > 0) && ($z < 1)) ? ( ($i < $fim) ? ", " : " e ") : "") . $r;
		}

	if(!$maiusculas){
		return($rt ? $rt : "zero");
	} else {

		if ($rt) $rt=preg_replace(" /E/ "," e ",ucwords($rt));
		return trim((($rt) ? ($rt) : "Zero"));
	}
}

function valorExtenso($valor = 0, $maiusculas = false) {

	$singular = array("centavo", "real", "mil", "milhão", "bilhão", "trilhão", "quatrilhão");
	$plural = array("centavos", "reais", "mil", "milhões", "bilhões", "trilhões",
		"quatrilhões");

	$c = array("", "cem", "duzentos", "trezentos", "quatrocentos",
		"quinhentos", "seiscentos", "setecentos", "oitocentos", "novecentos");
	$d = array("", "dez", "vinte", "trinta", "quarenta", "cinquenta",
		"sessenta", "setenta", "oitenta", "noventa");
	$d10 = array("dez", "onze", "doze", "treze", "quatorze", "quinze",
		"dezesseis", "dezesete", "dezoito", "dezenove");
	$u = array("", "um", "dois", "três", "quatro", "cinco", "seis",
		"sete", "oito", "nove");

	$z = 0;
	$rt = "";

	$valor = number_format($valor, 2, ".", ".");
	$inteiro = explode(".", $valor);
	for($i=0;$i<count($inteiro);$i++)
		for($ii=strlen($inteiro[$i]);$ii<3;$ii++)
			$inteiro[$i] = "0".$inteiro[$i];

		$fim = count($inteiro) - ($inteiro[count($inteiro)-1] > 0 ? 1 : 2);
		for ($i=0;$i<count($inteiro);$i++) {
			$valor = $inteiro[$i];
			$rc = (($valor > 100) && ($valor < 200)) ? "cento" : $c[$valor[0]];
			$rd = ($valor[1] < 2) ? "" : $d[$valor[1]];
			$ru = ($valor > 0) ? (($valor[1] == 1) ? $d10[$valor[2]] : $u[$valor[2]]) : "";

			$r = $rc.(($rc && ($rd || $ru)) ? " e " : "").$rd.(($rd &&
				$ru) ? " e " : "").$ru;
			$t = count($inteiro)-1-$i;
			$r .= $r ? " ".($valor > 1 ? $plural[$t] : $singular[$t]) : "";
			if ($valor == "000")$z++; elseif ($z > 0) $z--;
			if (($t==1) && ($z>0) && ($inteiro[0] > 0)) $r .= (($z>1) ? " de " : " ").$plural[$t];
			if ($r) $rt = $rt . ((($i > 0) && ($i <= $fim) &&
				($inteiro[0] > 0) && ($z < 1)) ? ( ($i < $fim) ? ", " : " e ") : "") . $r;
		}

	if(!$maiusculas){
		return($rt ? $rt : "zero");
	} else {

		if ($rt) $rt=preg_replace(" /E/ "," e ",ucwords($rt));
		return (($rt) ? ($rt) : "Zero");
	}
}

/**
Retornar a senha com 10 caracteres como maiúsculas, minusculas, números e símbolos:

<?php
   echo gerar_senha(10, true, true, true, true);
?>
Retornar a senha com 8 caracteres como maiúsculas, minusculas e números:

<?php
   echo gerar_senha(8, true, true, true, false);
?>
Retornar a senha com 6 caracteres como maiúsculas e minusculas:

<?php
   echo gerar_senha(6, true, true, false, false);    
?>

**/
function gerarSenha($tamanho, $maiusculas, $minusculas, $numeros, $simbolos){
	$ma = "ABCDEFGHIJKLMNOPQRSTUVYXWZ"; // $ma contem as letras maiúsculas
	$mi = "abcdefghijklmnopqrstuvyxwz"; // $mi contem as letras minusculas
	$nu = "0123456789"; // $nu contem os números
	$si = "!@#$%¨&*()_+="; // $si contem os símbolos
	$senha = "";

	if ($maiusculas){
		// se $maiusculas for "true", a variável $ma é embaralhada e adicionada para a variável $senha
		$senha .= str_shuffle($ma);
	}
 
    if ($minusculas){
        // se $minusculas for "true", a variável $mi é embaralhada e adicionada para a variável $senha
        $senha .= str_shuffle($mi);
    }
 
    if ($numeros){
        // se $numeros for "true", a variável $nu é embaralhada e adicionada para a variável $senha
        $senha .= str_shuffle($nu);
    }
 
    if ($simbolos){
        // se $simbolos for "true", a variável $si é embaralhada e adicionada para a variável $senha
        $senha .= str_shuffle($si);
    }
 
    // retorna a senha embaralhada com "str_shuffle" com o tamanho definido pela variável $tamanho
    return substr(str_shuffle($senha),0,$tamanho);
}