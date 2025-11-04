<?php

namespace App\Telegram;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Notifications\NotifyTelegramBot;

use App\Models\TelegramUser;
use App\Models\TelegramMensagem;
use App\User;

class TelegramBot
{
	protected $texto = [
		'1' => 'Se deseja cadastrar para receber notificações do sistema envie seu e-mail vinculado ao',
		'2' => 'Seu Telegram já está cadastrado em nosso sistema, se desejar trocar o e-mail digite "trocar"',
		'3' => 'Cadastro realizado com sucesso!',
		'4' => 'O sistema não possi cadastro com e-mail informado',
		'5' => 'Informe o novo e-mail:'
	];

	public function getMensagensTelegram()
	{
		$response = Http::get(Config::get('services.telegram_getUpdates'));
		$retornos = collect(json_decode($response->body(), true));

		foreach ($retornos['result'] as $retorno) {
			if(isset($retorno['message'])){
				// Verifica se tem o usuário, se não cria
				$userTelegram = TelegramUser::find($retorno['message']['from']['id']);

				if(!isset($userTelegram)){
					$userTelegram = TelegramUser::create([
						'id' => $retorno['message']['from']['id'],
						'usuario' => $retorno['message']['from']['first_name']
					]);
				}

				// Verifica se existe a mensagem, se não cria
				$mensagem = TelegramMensagem::find($retorno['update_id']);

				if(!isset($mensagem)){
					$mensagem = TelegramMensagem::create([
						'id' => $retorno['update_id'],
						'user_telegram_id' => $userTelegram->id,
						'mensagem' => $retorno['message']['text'],
					]);
				}

				// Deletando mensagem anteriores
				DB::table('telegram_mensagens')
					->where('id', '<', $mensagem->id)
					->where('user_telegram_id', '<', $userTelegram->id)
					->delete();
			}
		}

		$this->enviaMensagem();
	}

	public function enviaMensagem()
	{
		$mensagens = TelegramMensagem::where('respondida', 'N')->get();

		foreach ($mensagens as $mensagem) {
			$user = User::where('telegram_id', $mensagem->user_telegram_id)->first();

			if(isset($user)){
				if(strtolower($mensagem->mensagem) == 'trocar'){
					DB::table('users')->where('id', $user->id)->update([
						'telegram_id' => null
					]);
					$texto = $this->texto['5'];
				}else{
					$texto = $this->texto['2'].' E-mail atual : '.$user->email;
				}
			}else{
				if(filter_var($mensagem->mensagem, FILTER_VALIDATE_EMAIL)){
					$texto = $this->atualizaUserTelegram($mensagem->mensagem, $mensagem->user_telegram_id);
				}else{
					$texto = $this->texto['1'];
				}
			}

			Notification::route('telegram', $mensagem->user_telegram_id)
				->notify(new NotifyTelegramBot($texto));

			$mensagem->respondida = 'S';
			$mensagem->save();
		}
	}

	public function atualizaUserTelegram($email, $telegram_id)
	{
		$user = User::where('email', $email)->first();

		if(isset($user)){
			$user->telegram_id = $telegram_id;
			$user->save();

			$texto = $this->texto['3']."+%0A+ Obrigado ".$user->name."!";
		}else{
			$texto = $this->texto['4'];
		}

		return $texto;
	}
}