<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registrant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nrp',
        'email',
        'kelas',
        'telepon',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
