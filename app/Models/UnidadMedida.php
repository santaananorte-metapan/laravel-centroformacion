<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnidadMedida extends Model
{
    use HasFactory;
    protected $table = 'unidadmedida';
    public $timestamps = false;

    /** La usan los materiales de bodega y los materiales de los contratos. */
    public static function enUso($id): bool
    {
        return Materiales::where('id_medida', $id)->exists()
            || ContratoDetalle::where('id_unidadmedida', $id)->exists();
    }
}
