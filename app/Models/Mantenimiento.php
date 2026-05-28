<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mantenimiento extends Model
{
    protected $table = 'mantenimientos';

    protected $primaryKey = 'id_mantenimiento';

    public $timestamps = false;

    protected $fillable = [
        'id_equipo',
        'tipo_mantenimiento',
        'descripcion_falla',
        'acciones_realizadas',
        'fecha_mantenimiento',
    ];

    protected function casts(): array
    {
        return [
            'fecha_mantenimiento' => 'date',
        ];
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'id_equipo', 'id_equipo');
    }
}
