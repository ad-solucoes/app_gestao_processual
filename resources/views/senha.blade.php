<!DOCTYPE html>
<html lang="pt_BR">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<style>
		@page { margin: 20px 20px 20px 20px; }
		body{
			font-family: sans-serif;
			font-weight: bold;
			font-size: 19px;
			color: darkblue;
		}
		table{
			width: 100%;
			border-collapse: collapse;
		}
		table tr td{
			border: 1px solid darkblue;
		}
		img{
			position: relative;
			width: 100%;
			height: 120px;
			max-width: 100%;
		}
		.area-senha{
			position: relative;
		}
		.senha1{
			display: block;
			position: absolute;
			top: 23px;
			left: 35px;
		}
		.senha2{
			display: block;
			position: absolute;
			top: 19px;
			left: 105px;
		}
	</style>
</head>
<body>
	<table>
		<tr>
		<?php
			$linha = 1;
			$celula = 1;
		?>
		@for($i = $senha_inicial; $i <= $senha_final; $i++)
		
			<td>
				<div class="area-senha">
					<img src="{{ asset('images/Senha.jpg'); }}" alt="">
					<span class="senha1">{{ formatoId($i, 3) }}</span>
					<span class="senha2">{{ formatoId($i, 3) }}</span>
				</div>
			</td>
			@if(($celula % 3) == 0)
				</tr><tr>
				@php
					$linha++;
				@endphp
			@endif
			
			@php
				$celula++;
			@endphp
		@endfor
		</tr>
	</table>
</body>
</html>