<div class="table-responsive"><table id="tabla" class="table table-bordered table-hover tabla-azul w-100">
    <thead>
    <tr>
        <th>Código</th>
        <th>Proceso</th>
        <th>Proveedor</th>
        <th>Fecha Inicio</th>
        <th>Fecha Fin</th>
        <th>Estado</th>
        <th class="columna-opciones">Opciones</th>
    </tr>
    </thead>
    <tbody>

    @foreach($lista as $dato)
        <tr>
            <td>{{ $dato->codigo_texto }}</td>
            <td>{{ $dato->nombre_proceso }}</td>
            <td>{{ $dato->proveedor_nombre }}</td>
            <td data-order="{{ $dato->fecha_inicio_orden }}">{{ $dato->fecha_inicio_texto }}</td>
            <td data-order="{{ $dato->fecha_fin_orden }}">{{ $dato->fecha_fin_texto }}</td>
            <td><span class="badge {{ $dato->estado_clase }}">{{ $dato->estado_texto }}</span></td>
            <td class="text-nowrap">
                <button type="button" class="btn btn-primary btn-xs" onclick="informacion({{ $dato->id }})">
                    <i class="fas fa-edit" title="Editar"></i>&nbsp; Editar
                </button>
                <a href="{{ url('/admin/contrato/detalle/'.$dato->id) }}" class="btn btn-info btn-xs">
                    <i class="fas fa-list" title="Datos del Contrato"></i>&nbsp; Datos del Contrato
                </a>
            </td>
        </tr>
    @endforeach

    </tbody>
</table></div>
