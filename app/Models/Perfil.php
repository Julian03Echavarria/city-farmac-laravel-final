<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = 'perfiles';

    protected $fillable = ['nombre', 'secciones', 'activo'];

    protected $casts = [
        'secciones' => 'array',
        'activo' => 'boolean',
    ];

    public function usuarios()
    {
        return $this->hasMany(User::class, 'perfil_id');
    }
}