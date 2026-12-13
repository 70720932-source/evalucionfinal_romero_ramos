<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Postulación de un trabajador a una oferta. */
class Postulacion extends Model
{
    protected $table = 'postulaciones';

    protected $fillable = ['user_id', 'mensaje', 'estado'];

    protected $attributes = ['estado' => 'pendiente'];

    public function oferta()
    {
        return $this->belongsTo(Oferta::class);
    }

    public function trabajador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
