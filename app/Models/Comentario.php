<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['producto_id', 'email', 'comentario', 'ranking', 'ip', 'aprobado'];
    
    protected $casts = [
        'ranking' => 'integer',
        'aprobado' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}