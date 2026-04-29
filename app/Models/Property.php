<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
    'user_id',
    'title',
    'type',
    'region',
    'area',
    'price',
    'rooms',
    'description',
    'status'
];
}
