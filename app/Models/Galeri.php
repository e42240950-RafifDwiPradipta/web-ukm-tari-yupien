<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeries';

    protected $fillable = [
        'judul',
        'foto',
        'kategori',
    ];
}