<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EBook extends Model
{
    protected $fillable = [
        'title',
        'file',
        'cover'
    ];
}
