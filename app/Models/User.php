<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'orgao_id',
        'name',
        'email',
        'email_verified_at',
        'password',
        'admin',
        'is_provisional',
        'password_provisional',
        'last_login_at',
        'last_login_ip',
        'token_access',
        'telegram_id',
        'status'
    ];

    public $messages = [
        'name.required' => 'O campo "Nome do Usuário" é obrigatório.',
        'email.required' => 'O campo "E-mail" é obrigatório.',
        'email.unique' => 'Este e-mail já está em uso.'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('name', 'like', '%'.$val.'%');
    }

    public function rolesUser(){
        $data = [];

        $roles = $this->roles;

        foreach ($roles as $key => $value) {
            $data[] = $value->name;
        }

        return $data;
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'orgao_id');
    }

    public function acessos()
    {
        return $this->hasMany(Acesso::class);
    }

    public function registerAccess()
    {
        return $this->acessos()->create([
            'user_id'   => $this->id,
            'datetime'  => date('YmdHis'),
        ]);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }

    public function routeNotificationForTelegram()
    {
        return $this->telegram_id;
    }
}
