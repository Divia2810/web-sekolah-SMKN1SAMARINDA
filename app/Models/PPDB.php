<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PPDB extends Model
{
    protected $table = 'ppdbs';

    protected $fillable = [
        'title',
        'image',
        'schedule',
        'description',
        'link',
    ];
}
