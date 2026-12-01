<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NormalUser extends Model
{
    protected $table = 'normal_user';
        
    protected $fillable = [
        'isAdmin',
        'username',
        'email',
        'password',
        'nId'
    ];

    public function services(){
        return $this->hasMany(Service::class, 'sfId');
    }

    public function products(){
        return $this->hasMany(Product::class, 'pfId');
    }
}
