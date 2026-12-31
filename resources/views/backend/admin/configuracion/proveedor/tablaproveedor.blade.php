<div class="table-responsive"><table id="tabla" class="table table-bordered table-hover tabla-azul w-100">
    <thead>
    <tr>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th class="columna-opciones">Opciones</th>
    </tr>
    </thead>
    <tbody>

    @foreach($lista as $dato)
        <tr>
            <td>{{ $dato->nombre }}</td>
            <td>{{ $dato->telefono }}</td>
            <td>
                <button type="button" class="btn btn-primary btn-xs" onclick="informacion({{ $dato->id }})">
                    <i class="fas fa-edit" title="Editar"></i>&nbsp; Editar
                </button>
            </td>
        </tr>
    @endforeach

    </tbody>
</table></div>
