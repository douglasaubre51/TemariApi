<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Service extends Model
{
    protected $table = 'service';

    protected $fillable = [
        'sId',
        'name',
        'detail',
        'category',
        'subcategory',
        'country',
        'state',
        'city',
        'sfId',
        'area',
        'price'
    ];
}

