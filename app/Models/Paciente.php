<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombres',
        'apellidos',
        'ci',
        'fecha_nacimiento',
        'edad',
        'ocupacion',
        'procedencia',
        'sexo',
        'estado_civil',
        'celular',
        'zona',
        'direccion',
        'responsable',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    /* Relaciones */
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function historial()
    {
        return $this->hasOne(Historial::class)->latestOfMany();
    }

    /* Accesor para "nombre completo" */
    public function getNombreCompletoAttribute()
    {
        return $this->nombres . ' ' . $this->apellidos;
    }

    /* Mutator para calcular edad automáticamente */
    public function setFechaNacimientoAttribute($value)
    {
        $this->attributes['fecha_nacimiento'] = $value;
        $this->attributes['edad'] = \Carbon\Carbon::parse($value)->age;
    }
}