<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class libro extends Model
{
    use HasFactory;

    protected $table = 'libro';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'isbn',
        'editorial',
        'año_publicacion',
        'genero',
        'num_paginas',
        'idioma',
        'precio',
        'stock',
        'descripcion',
        'autor'
    ];
}
