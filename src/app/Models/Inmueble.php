<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inmueble extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'fotos',
        'precio',
        'numero_cuartos',
        'numero_banos',
        'numero_pisos',
        'tamano_construccion',
        'tamano_terreno',
        'ciudad',
        'latitud',
        'longitud',
        'direccion',
        'descripcion',
        'disponibilidad',
        'tipo',
        'agente_id'
    ];

    protected $casts = [
        'fotos' => 'array',
        'precio' => 'decimal:2',
        'numero_banos' => 'decimal:2',
        'tamano_construccion' => 'decimal:2',
        'tamano_terreno' => 'decimal:2',
        'disponibilidad' => 'boolean',
        'latitud' => 'decimal:8',
        'longitud' => 'decimal:8'
    ];

    // Agente captador/responsable de la propiedad (opcional).
    public function agente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agente_id');
    }

    // Accessor para mostrar el precio formateado
    public function getPrecioFormateadoAttribute()
    {
        return '$' . number_format($this->precio, 2);
    }

    // Scope para filtrar por disponibilidad
    public function scopeDisponible($query)
    {
        return $query->where('disponibilidad', true);
    }

    // Scope para filtrar por tipo
    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    // Scope para filtrar por ciudad
    public function scopeCiudad($query, $ciudad)
    {
        return $query->where('ciudad', $ciudad);
    }
}