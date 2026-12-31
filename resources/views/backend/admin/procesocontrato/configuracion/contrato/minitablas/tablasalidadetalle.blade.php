@php $disponible = $detalle->cantidad - $totalRetirado; @endphp

<div class="row mb-3">
    <div class="col-md-12">
        <h5 class="mb-1">{{ $detalle->nombre }}</h5>
        <span class="text-muted">
            U/M: {{ $detalle->unidadMedida->nombre ?? '' }}
            &nbsp;|&nbsp; Unidades Asignadas: {{ $detalle->departamentos->pluck('nombre')->join(', ') }}
        </span>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <div class="dato-resumen">
            <span class="field-label">Cantidad Contratada</span>
            <b>{{ $detalle->cantidad }}</b>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dato-resumen">
            <span class="field-label">Total Retirado</span>
            <b>{{ $totalRetirado }}</b>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dato-resumen">
            <span class="field-label">Disponible</span>
            <b class="{{ $disponible < 0 ? 'text-danger' : 'text-success' }}">{{ $disponible }}</b>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-sm tabla-azul">
        <thead>
        <tr>
            <th>Fecha</th>
            <th>No. Factura</th>
            <th>Fecha Factura</th>
            <th>Destino</th>
            <th>Descripción</th>
            <th class="text-right">Cantidad</th>
        </tr>
        </thead>
        <tbody>
        @forelse($salidas as $dato)
            <tr>
                <td>{{ date('d/m/Y', strtotime($dato->fecha)) }}</td>
                <td>{{ $dato->no_factura }}</td>
                <td>{{ $dato->fecha_factura ? date('d/m/Y', strtotime($dato->fecha_factura)) : '' }}</td>
                <td>{{ $dato->otra_unidad ? $dato->destino : '-' }}</td>
                <td>{{ $dato->descripcion }}</td>
                <td class="text-right">{{ $dato->cantidad }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Este ítem no tiene salidas registradas</td>
            </tr>
        @endforelse
        </tbody>
        @if($salidas->count() > 0)
            <tfoot>
            <tr>
                <th colspan="5" class="text-right">Total</th>
                <th class="text-right">{{ $totalRetirado }}</th>
            </tr>
            </tfoot>
        @endif
    </table>
</div>
