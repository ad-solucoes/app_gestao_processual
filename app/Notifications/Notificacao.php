<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Notificacao extends Notification implements ShouldQueue
{
    use Queueable;

    protected array $data;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toDatabase($notifiable)
    {
        if(isset($this->data['type'])){
            if(empty($this->data['type'])){
                $type = 'info';
            }else{
                $type = $this->data['type'];
            }
        }else{
            $type = 'info';
        }

        if($type == 'info'){
            $icon = 'fa fa-info-circle';
        }elseif($type == 'success'){
            $icon = 'fa fa-check';
        }elseif($type == 'warning'){
            $icon = 'fas fa-exclamation-triangle';
        }elseif($type == 'danger'){
            $icon = 'fa fa-times';
        }else{
            $icon = 'fa fa-info-circle';
        }

        return [
            'type' => $type,
            'icon' => $icon,
            'title' => isset($this->data['title']) ? $this->data['title'] : '',
            'description' => isset($this->data['description']) ? $this->data['description'] : '',
            'url' => isset($this->data['url']) ? $this->data['url'] : '',
            auth()->user()
        ];
    }
}
