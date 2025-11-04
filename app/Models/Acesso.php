<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class Acesso extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'datetime'];

    public function usuario(){
        return $this->belongsTo(User::class);
    }
}
