<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Departamentos extends Model
{
    use HasFactory;
    protected $table = 'departamentos';
    public $timestamps = false;

    // Salidas cuya acta la tiene como unidad solicitante
    public function salidas()
    {
        return $this->hasMany(Salidas::class, 'acta_id_departamento');
    }

    /** Ids de las unidades que aparecen en contratos o en sus salidas. */
    public static function idsEnContratos(): array
    {
        return DB::table('contrato_detalle_departamento')->select('id_departamento as id')
            ->union(DB::table('retiro_contrato')->whereNotNull('id_departamento_destino')->select('id_departamento_destino as id'))
            ->union(DB::table('retiro_contrato_detalle')->whereNotNull('id_departamento')->select('id_departamento as id'))
            ->pluck('id')->all();
    }
}
