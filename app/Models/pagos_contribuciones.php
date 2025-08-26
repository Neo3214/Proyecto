<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagos_contribuciones extends Model
{
    use HasFactory;

    protected $table = 'pagos_contribuciones';
    protected $primaryKey = 'id_pago';

    protected $fillable = [
        'clave_catastral',
        'concepto',
        'monto',
        'fecha_pago',
        'metodo_pago',
        'estatus',
    ];
}
