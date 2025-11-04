<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramMensagem extends Model
{
    public $incrementing = false;

    protected $table = 'telegram_mensagens';

    protected $fillable = [
        'id',
        'user_telegram_id',
        'mensagem'
    ];
}
