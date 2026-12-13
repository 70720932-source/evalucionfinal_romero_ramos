<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Oferta de trabajo publicada por un contratista. */
class Oferta extends Model
{
    public const CATEGORIAS = ['Construcción', 'Comercio', 'Gastronomía', 'Limpieza', 'Transporte', 'Tecnología', 'Educación', 'Otros'];

    public const DISTRITOS = ['Huancayo', 'El Tambo', 'Chilca', 'Pilcomayo', 'San Agustín de Cajas', 'Sapallanga'];

    protected $fillable = ['titulo', 'descripcion', 'categoria', 'distrito', 'pago', 'estado'];

    public function contratista()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}
