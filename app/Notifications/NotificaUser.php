<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

use App\User;

class NotificaUser extends Notification implements ShouldQueue
{
    use Queueable;

    private $usuario;
    private $type;
    private $url;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(User $usuario, $type, $url = '')
    {
        $this->usuario = $usuario;
        $this->type = $type;
        $this->url = $url;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        if($this->type == 'enviar_senha_provisoria'){
            return (new MailMessage)
                ->subject('Envio da Senha Provisória')
                ->view('emails.users.enviar_senha_provisoria', [
                    'usuario' => $this->usuario
                ]);
        }elseif($this->type == 'alteracao_senha'){
            return (new MailMessage)
                ->subject('Alteração de Senha')
                ->view('emails.users.alteracao_senha', [
                    'usuario' => $this->usuario
                ]);
        }elseif($this->type == 'confirmacao_email'){
            return (new MailMessage)
                ->subject('Confirmação de E-mail')
                ->view('emails.users.confirmacao_email', [
                    'usuario' => $this->usuario,
                    'url' => $this->url
                ]);
        }elseif($this->type == 'primeiro_acesso'){
            return (new MailMessage)
                ->subject('Primeiro Acesso')
                ->view('emails.users.primeiro_acesso', [
                    'usuario' => $this->usuario,
                    'url' => $this->url
                ]);
        }elseif($this->type == 'teste_email'){
            return (new MailMessage)
                ->subject('Primeiro Acesso')
                ->view('emails.users.teste_email', [
                    'usuario' => $this->usuario,
                    'url' => $this->url
                ]);
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        // return [
        //     'mensagem' => 'Obrigado por se cadastrar no Sistema!!!',
        //     $this->usuario
        // ];
    }
}
