{{-- Diseño azul de las pantallas de Proveedores y Procesos Contrato (el mismo de las pantallas de bodega). --}}
<style>
    .seccion-header {
        background: linear-gradient(135deg, #1a3a6b 0%, #2156af 100%);
        border-radius: 10px 10px 0 0;
        padding: 12px 18px;
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;
    }
    .seccion-header h3 {
        color: #fff; font-size: 14px; font-weight: 700;
        letter-spacing: .05em; text-transform: uppercase; margin: 0;
    }
    .card-info {
        border: none; border-radius: 10px;
        box-shadow: 0 2px 18px rgba(33,86,175,.13); margin-bottom: 20px;
    }
    .field-label {
        font-size: 11px; font-weight: 700; color: #6b7a99;
        text-transform: uppercase; letter-spacing: .06em;
        margin-bottom: 5px; display: block;
    }
    .field-label small { text-transform: none; font-weight: 400; }

    .tabla-azul thead th {
        background: #2f6bc9; color: #fff; font-size: 11px; font-weight: 700;
        letter-spacing: .04em; text-transform: uppercase;
        border-color: #2f6bc9; padding: 10px 12px; white-space: nowrap;
    }
    .tabla-azul tbody td { vertical-align: middle; font-size: 14px; padding: 9px 12px; }
    .tabla-azul tfoot th { background: #f4f7fc; font-weight: 700; padding: 10px 12px; }
    .tabla-azul .columna-opciones { width: 1%; white-space: nowrap; }

    .modal-azul { background: #2156af; }
    .modal-azul .modal-title, .modal-azul .close { color: #fff; }

    /* Historial de retiros: tiene 11 columnas, se compacta para que quepan las opciones */
    .tabla-retiros thead th { white-space: normal; padding: 8px; }
    .tabla-retiros tbody td { font-size: 13px; padding: 8px; }
    .tabla-retiros .opciones-retiro { min-width: 150px; }
    .tabla-retiros .opciones-retiro .btn { margin: 1px 0; }

    /* Cifras de resumen */
    .dato-resumen { background: #f4f7fc; border-radius: 8px; padding: 12px 16px; height: 100%; }
    .dato-resumen b { font-size: 18px; }
</style>
