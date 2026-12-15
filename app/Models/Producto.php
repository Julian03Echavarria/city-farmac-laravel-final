<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'categoria_id',
        'marca_id',
        'modelo',
        'imagen',
        'destacado',
        'activo',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'destacado' => 'boolean',
        'activo' => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class, 'producto_id');
    }

    public function getImagenUrlAttribute(): string
    {
        if (!$this->imagen) {
            return asset('img/default.jpg');
        }

        $limpia = ltrim($this->imagen, '/');

        if (Str::startsWith($limpia, ['http://', 'https://'])) {
            return $limpia;
        }

        if (Str::startsWith($limpia, 'img/')) {
            return asset($limpia);
        }

        if (Str::startsWith($limpia, 'storage/')) {
            $sinStorage = Str::after($limpia, 'storage/');
            return is_file(public_path('img/' . $sinStorage))
                ? asset('img/' . $sinStorage)
                : asset($limpia);
        }

        return is_file(public_path('img/productos/' . $limpia))
            ? asset('img/productos/' . $limpia)
            : asset('img/' . $limpia);
    }
}