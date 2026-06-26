<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    protected $table = 'materiales';

    protected $fillable = [
        'codigo',
        'unidad_medida',
        'descripcion',
        'ubicacion',
        'categoria_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'codigo';
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function materialUnidades(): HasMany
    {
        return $this->hasMany(MaterialUnidad::class);
    }
}