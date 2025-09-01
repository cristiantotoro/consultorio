<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historial extends Model
{
    use HasFactory;

    protected $fillable = [
        'paciente_id',
        'anamnesis',
        'antecedentes',
        'odontograma',
        'observaciones',
    ];

    /** Cast automáticos para campos JSON */
    protected $casts = [
        'anamnesis'    => 'array',
        'antecedentes' => 'array',
        'odontograma'  => 'array',
    ];

    /* Relación con Paciente */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}