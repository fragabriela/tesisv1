<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeguimientoTesis extends Model
{
    use HasFactory;

    protected $table = 'tesis_seguimientos';

    protected $fillable = [
        'tesis_id', 'etapa', 'estado', 'fecha', 'observaciones', 'created_by',
    ];

    protected $casts = ['fecha' => 'date'];

    public const ETAPAS = [
        'presentacion_tema' => 'Presentación del tema de tesis',
        'aprobacion_tema' => 'Aprobación del tema de tesis',
        'inicio_desarrollo' => 'Inicio del desarrollo de la tesis',
        'seguimiento_tutor' => 'Seguimiento y revisión del tutor',
        'aprobacion_tutor' => 'Aprobación de la tesis por el tutor',
        'predefensa' => 'Predefensa de tesis',
        'correcciones_finales' => 'Correcciones finales',
        'defensa_final' => 'Defensa final de tesis',
        'finalizacion' => 'Finalización del proceso',
    ];

    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'en_proceso' => 'En proceso',
        'finalizada' => 'Finalizada',
    ];

    public function tesis()
    {
        return $this->belongsTo(Tesis::class, 'tesis_id');
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
