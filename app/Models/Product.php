<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
    protected $table = 'product';

    protected $fillable = [
        'pId',
        'name',
        'detail',
        'category',
        'subcategory',
        'country',
        'state',
        'city',
        'area',
        'price',
        'pfId'
    ];
}
