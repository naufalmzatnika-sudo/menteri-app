<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menteri extends Model
{
    protected $fillable = ['nama', 'tanggal_lahir', 'jabatan'];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
}