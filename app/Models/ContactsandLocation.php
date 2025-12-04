<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactsandLocation extends Model
{
    protected $table = 'contacts';

    protected $fillable = [
        'nama',
        'email',
        'pesan',
    ];
}
