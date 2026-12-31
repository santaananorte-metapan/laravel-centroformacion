<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

/** Lo que usan los contratos no se puede borrar desde los catálogos compartidos con bodega. */
class CatalogosContratoTest extends TestCase
{
    use RefreshDatabase;

    /** RefreshDatabase borra tablas: nunca debe correr sobre la base real. */
    protected function beforeRefreshingDatabase(): void
    {
        if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
            throw new \RuntimeException('Los tests solo pueden usar sqlite en memoria.');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $u = new Usuario();
        $u->forceFill(['nombre' => 'Ana', 'usuario' => 'ana', 'password' => 'x'])->save();
        $this->actingAs($u, 'admin');
        Gate::before(fn () => true);

        DB::table('unidadmedida')->insert([['id' => 1, 'nombre' => 'GALON'], ['id' => 2, 'nombre' => 'PIE']]);
        DB::table('departamentos')->insert(array_map(fn ($i) => ['id' => $i, 'nombre' => "UNIDAD $i"], [1, 2, 3, 4]));
        DB::table('proveedores')->insert(['id' => 1, 'nombre' => 'PROVEEDOR']);
        DB::table('contrato')->insert(['id' => 1, 'id_proveedor' => 1, 'nombre_proceso' => 'COMPRA', 'fecha_inicio' => '2026-01-01', 'fecha_fin' => '2026-12-31']);
        DB::table('contrato_detalle')->insert(['id' => 1, 'id_contrato' => 1, 'id_unidadmedida' => 1, 'nombre' => 'PINTURA', 'cantidad' => 5, 'precio' => 2]);
        DB::table('contrato_detalle_departamento')->insert(['id_contrato_detalle' => 1, 'id_departamento' => 1, 'cantidad' => 5]);
        DB::table('retiro_contrato')->insert(['id' => 1, 'id_contrato' => 1, 'id_departamento_destino' => 2, 'fecha' => '2026-02-01']);
        DB::table('retiro_contrato_detalle')->insert(['id_retiro_contrato' => 1, 'id_contrato_detalle' => 1, 'id_departamento' => 3, 'cantidad' => 1]);
    }

    public function test_medida_de_un_contrato_no_se_edita_ni_borra(): void
    {
        $html = $this->get('/admin/unidadmedida/tabla/index')->assertOk()->getContent();
        $this->assertSame([1, 1], [substr_count($html, 'explicarBloqueo('), substr_count($html, 'borrar(')]);

        $this->postJson('/admin/unidadmedida/editar', ['id' => 1, 'medida' => 'LITRO'])->assertJson(['success' => 3]);
        $this->postJson('/admin/unidadmedida/borrar', ['id' => 1])->assertJson(['success' => 3]);
        $this->postJson('/admin/unidadmedida/borrar', ['id' => 2])->assertJson(['success' => 1]);
    }

    public function test_unidad_de_un_contrato_no_se_borra(): void
    {
        $html = $this->get('/admin/departamentos/tabla/index')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'borrar('));

        foreach ([1, 2, 3] as $id) {
            $this->postJson('/admin/departamentos/borrar', ['id' => $id])->assertJson(['success' => 3]);
        }
        $this->postJson('/admin/departamentos/borrar', ['id' => 4])->assertJson(['success' => 1]);
    }

    public function test_paginas_propias_de_contratos_abren(): void
    {
        foreach (['/admin/proveedor/index', '/admin/proveedor/tabla/index', '/admin/contrato/index', '/admin/contrato/tabla/index',
            '/admin/contrato/detalle/1', '/admin/contrato/detalle/tabla/1', '/admin/contrato/detalle/salidas/1', '/admin/contrato/registrosalida/index',
            '/admin/historial/contratos/salidas', '/admin/historial/contratos/salidas/tabla', '/admin/historial/contratos/salidas/extras/1',
            '/admin/reporte/contratos'] as $ruta) {
            $this->get($ruta)->assertOk();
        }
    }
}
