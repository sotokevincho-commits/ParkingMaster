@extends('layouts.parking')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Gestión de espacios</h1>
        <p class="subtitle">Visualiza y administra el estado de todos los espacios del parqueadero.</p>
      </div>
      <button type="button" class="btn-gold" onclick="nuevoEspacio()">+ Nuevo espacio</button>
    </header>

    <section class="panel-card">
      <div class="legend-bar">
        <span class="legend-item"><i class="dot dot-green"></i> Disponible</span>
        <span class="legend-item"><i class="dot dot-red"></i> Ocupado</span>
        <span class="legend-item"><i class="dot dot-amber"></i> Reservado</span>
      </div>

      @php
        $espaciosPorSede = $espacios->groupBy('nombreParqueadero');
      @endphp

      @forelse($espaciosPorSede as $nombreSede => $listaEspacios)
        <div style="margin-bottom: 1.75rem;">
          <h4 style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 0.85rem;">
            <i class="fa-solid fa-location-dot fa-fw"></i> {{ $nombreSede ?: 'Sin sede asignada' }}
          </h4>

          <div class="spaces-matrix">
            @foreach($listaEspacios as $espacio)
              @php
                $estado = strtolower((string) $espacio->estado);
                $clase = $estado === 'ocupado' ? 'busy' : ($estado === 'reservado' ? 'reserved' : 'free');
                $detalle = $detallesPorEspacio[$espacio->numero] ?? null;
              @endphp

              <div
                class="space-tile {{ $clase }}"
                onclick='verDetalleEspacio(@json($espacio->numero), @json($espacio->nombreParqueadero), @json(ucfirst($estado)), @json($detalle))'
              >
                <strong>{{ $espacio->numero }}</strong>
                <small>{{ ucfirst($estado) }}</small>
                <span style="display:block; font-size:0.7rem; opacity:0.75; margin-top:3px;">
                  {{ $espacio->tipoVehiculo ?? 'General' }}
                </span>
              </div>
            @endforeach
          </div>
        </div>
      @empty
        <p class="subtitle">No hay espacios registrados todavía.</p>
      @endforelse
    </section>

    <form id="form-nuevo-espacio" action="{{ route('parking.espacios.store') }}" method="POST" style="display:none;">
      @csrf
      <input type="hidden" name="numero" id="input-nuevo-numero">
      <input type="hidden" name="nombreParqueadero" id="input-nuevo-parqueadero">
      <input type="hidden" name="tipoVehiculo" id="input-nuevo-tipo">
      <input type="hidden" name="estado" id="input-nuevo-estado">
    </form>

    <form id="form-estado-espacio" method="POST" style="display:none;">
      @csrf
      @method('PATCH')
      <input type="hidden" name="nombreParqueadero" id="input-cambio-parqueadero">
      <input type="hidden" name="estado" id="input-cambio-estado">
    </form>

    <form id="form-checkout-rapido" method="POST" style="display:none;">
      @csrf
    </form>
  </main>
</div>

<script>
function verDetalleEspacio(numero, nombreParqueadero, estado, detalle) {
  if (estado === 'Ocupado' && detalle) {
    Swal.fire({
      title: `Detalle del espacio ${numero}`,
      background: '#0f172a',
      color: '#f8fafc',
      html: `
        <div style="text-align:left; font-size:0.92rem; line-height:1.7;">
          <div style="background:rgba(239,68,68,0.15); border:1px solid rgba(239,68,68,0.4); padding:10px 14px; border-radius:10px; color:#fca5a5; margin-bottom:14px;">
            <strong>ESPACIO ${numero}</strong> (${nombreParqueadero}) — OCUPADO
          </div>
          <p><strong>Placa:</strong> ${detalle.placa}</p>
          <p><strong>Tipo de vehículo:</strong> ${detalle.tipo}</p>
          <p><strong>Propietario / referencia:</strong> ${detalle.cliente}</p>
          <p><strong>Fecha de entrada:</strong> ${detalle.fecha}</p>
          <p><strong>Hora de entrada:</strong> ${detalle.hora}</p>
          <p><strong>Tiempo en el parqueadero:</strong> <span style="color:#38bdf8; font-weight:700;">${detalle.tiempo}</span></p>
        </div>
      `,
      showCancelButton: true,
      confirmButtonText: 'Registrar Salida',
      cancelButtonText: 'Cerrar',
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#475569'
    }).then((result) => {
      if (result.isConfirmed) {
        const form = document.getElementById('form-checkout-rapido');
        form.action = `/movimientos/${detalle.idMovimiento}/checkout`;
        form.submit();
      }
    });
    return;
  }

  Swal.fire({
    title: `Espacio ${numero} (${nombreParqueadero})`,
    text: 'Selecciona el nuevo estado para esta celda:',
    input: 'select',
    inputOptions: {
      Disponible: 'Disponible',
      Reservado: 'Reservado',
      Ocupado: 'Ocupado'
    },
    inputValue: estado,
    background: '#0f172a',
    color: '#f8fafc',
    showCancelButton: true,
    confirmButtonText: 'Guardar estado',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#3b82f6'
  }).then((res) => {
    if (res.isConfirmed && res.value) {
      const form = document.getElementById('form-estado-espacio');
      form.action = `/espacios/${encodeURIComponent(numero)}/estado`;
      document.getElementById('input-cambio-parqueadero').value = nombreParqueadero;
      document.getElementById('input-cambio-estado').value = res.value;
      form.submit();
    }
  });
}

function nuevoEspacio() {
  const opcionesParqueadero = `
    @forelse($parqueaderos as $p)
      @php $nombrePq = $p->nombre ?? $p->nombreParqueadero; @endphp
      <option value="{{ $nombrePq }}">{{ $nombrePq }}</option>
    @empty
      <option value="Parqueadero Central">Parqueadero Central</option>
    @endforelse
  `;

  const opcionesTipo = `
    <option value="">General (Cualquier vehículo)</option>
    @foreach($tarifas as $t)
      <option value="{{ $t->tipoVehiculo }}">{{ $t->tipoVehiculo }}</option>
    @endforeach
  `;

  Swal.fire({
    title: 'Crear nuevo espacio',
    background: '#0f172a',
    color: '#f8fafc',
    html: `
      <div style="display:flex; flex-direction:column; gap:10px; text-align:left;">
        <label>Código o número de celda *</label>
        <input id="swal-esp-numero" class="swal2-input" style="margin:0; text-transform:uppercase;" placeholder="Ej: A-03, M-02">

        <label>Parqueadero *</label>
        <select id="swal-esp-parqueadero" class="swal2-select" style="margin:0; width:100%; background:#1e293b; color:#fff;">
          ${opcionesParqueadero}
        </select>

        <label>Tipo de vehículo</label>
        <select id="swal-esp-tipo" class="swal2-select" style="margin:0; width:100%; background:#1e293b; color:#fff;">
          ${opcionesTipo}
        </select>

        <label>Estado inicial *</label>
        <select id="swal-esp-estado" class="swal2-select" style="margin:0; width:100%; background:#1e293b; color:#fff;">
          <option value="Disponible" selected>Disponible</option>
          <option value="Reservado">Reservado</option>
          <option value="Ocupado">Ocupado</option>
        </select>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Crear espacio',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#3b82f6',
    preConfirm: () => {
      const numero = document.getElementById('swal-esp-numero').value.trim();
      const parqueadero = document.getElementById('swal-esp-parqueadero').value;
      const tipo = document.getElementById('swal-esp-tipo').value;
      const estado = document.getElementById('swal-esp-estado').value;

      if (!numero || !parqueadero) {
        Swal.showValidationMessage('Completa el código de celda y el parqueadero');
        return false;
      }
      return { numero, parqueadero, tipo, estado };
    }
  }).then((res) => {
    if (res.isConfirmed) {
      document.getElementById('input-nuevo-numero').value = res.value.numero;
      document.getElementById('input-nuevo-parqueadero').value = res.value.parqueadero;
      document.getElementById('input-nuevo-tipo').value = res.value.tipo;
      document.getElementById('input-nuevo-estado').value = res.value.estado;
      document.getElementById('form-nuevo-espacio').submit();
    }
  });
}
</script>
@endsection