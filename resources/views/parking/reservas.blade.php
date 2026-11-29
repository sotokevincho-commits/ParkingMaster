@extends('layouts.parking')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Reservas</h1>
        <p class="subtitle">Gestiona las reservas de espacios.</p>
      </div>
      <button type="button" class="btn-gold" onclick="abrirModalReserva()">+ Nueva reserva</button>
    </header>

<section class="panel-card" style="margin-bottom:1.25rem;">
  <div class="search-box-fa">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input type="text" id="buscar-reserva" placeholder="Buscar por placa, nombre o número de reserva..." onkeyup="filtrarReservas()">
  </div>
</section>

    <section class="panel-card">
      <div class="table-wrapper">
        <table class="parking-table" id="tabla-reservas">
          <thead>
            <tr>
              <th>ID</th>
              <th>PLACA</th>
              <th>NOMBRE</th>
              <th>ESPACIO</th>
              <th>FECHA Y HORA</th>
              <th>ESTADO</th>
              <th>ACCIONES</th>
            </tr>
          </thead>
          <tbody>
            @forelse($reservas as $res)
              @php
                $idRes = $res->idReserva ?? $res->id ?? '';
                $est = strtolower((string) ($res->estado ?? 'activo'));
                $pill = $est === 'cancelada' ? 'status-cancelada' : ($est === 'pendiente' ? 'status-pendiente' : 'status-activo');
              @endphp
              <tr>
                <td>RES{{ str_pad($idRes, 3, '0', STR_PAD_LEFT) }}</td>
                <td><strong>{{ $res->placaVehiculo ?? '-' }}</strong></td>
                <td>{{ $res->nombreCliente ?? 'Cliente' }}</td>
                <td>{{ $res->numeroEspacio ?? '-' }}</td>
                <td>{{ isset($res->fechaReserva) ? \Carbon\Carbon::parse($res->fechaReserva)->format('d/m - H:i') : '-' }}</td>
                <td><span class="status-pill {{ $pill }}">{{ ucfirst($est) }}</span></td>
                <td>
                  <form action="{{ route('parking.reservas.estado', $idRes) }}" method="POST" style="display:inline-flex; gap:0.4rem;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" name="estado" value="Activo" class="btn-edit-sm" title="Confirmar">
  <i class="fa-solid fa-check"></i>
</button>
<button type="submit" name="estado" value="Cancelada" class="btn-danger-sm" title="Cancelar">
  <i class="fa-solid fa-xmark"></i>
</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" style="text-align:center; padding:1.5rem; color:var(--text-muted);">
                  No hay reservas registradas. Haz clic en "+ Nueva reserva" para crear una.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <form id="form-nueva-reserva" action="{{ route('parking.reservas.store') }}" method="POST" style="display:none;">
      @csrf
      <input type="hidden" name="placa" id="res-placa">
      <input type="hidden" name="nombre" id="res-nombre">
      <input type="hidden" name="espacio" id="res-espacio">
      <input type="hidden" name="fecha" id="res-fecha">
      <input type="hidden" name="hora" id="res-hora">
    </form>
  </main>
</div>

<script>
function filtrarReservas() {
  const filtro = document.getElementById('buscar-reserva').value.toLowerCase();
  document.querySelectorAll('#tabla-reservas tbody tr').forEach(row => {
    row.style.display = row.innerText.toLowerCase().includes(filtro) ? '' : 'none';
  });
}

function abrirModalReserva() {
  const opcionesEspacio = `@foreach($espaciosDisponibles as $e)<option value="{{ $e->numero }}">{{ $e->numero }}</option>@endforeach`;

  Swal.fire({
    title: 'Nueva Reserva',
    background: '#0f172a',
    color: '#f8fafc',
    html: `
      <div style="display:flex; flex-direction:column; gap:10px; text-align:left;">
        <label>Placa del vehículo</label>
        <input id="swal-placa" class="swal2-input" style="margin:0; text-transform:uppercase;" placeholder="Ej: XYZ789">
        <label>Nombre del cliente</label>
        <input id="swal-nombre" class="swal2-input" style="margin:0;" placeholder="Ej: Juan Pérez">
        <label>Espacio disponible</label>
        <select id="swal-espacio" class="swal2-select" style="margin:0; width:100%; background:#1e293b; color:#fff;">
          ${opcionesEspacio}
        </select>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
          <div>
            <label>Fecha</label>
            <input id="swal-fecha" type="date" class="swal2-input" style="margin:0; width:100%;" value="{{ now()->toDateString() }}">
          </div>
          <div>
            <label>Hora</label>
            <input id="swal-hora" type="time" class="swal2-input" style="margin:0; width:100%;" value="{{ now()->format('H:i') }}">
          </div>
        </div>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Guardar Reserva',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#b4833e',
    preConfirm: () => {
      const placa = document.getElementById('swal-placa').value.trim();
      const nombre = document.getElementById('swal-nombre').value.trim();
      const espacio = document.getElementById('swal-espacio').value;
      const fecha = document.getElementById('swal-fecha').value;
      const hora = document.getElementById('swal-hora').value;
      if (!placa || !nombre || !espacio) {
        Swal.showValidationMessage('Completa placa, nombre y espacio disponible');
        return false;
      }
      return { placa, nombre, espacio, fecha, hora };
    }
  }).then((result) => {
    if (result.isConfirmed) {
      document.getElementById('res-placa').value = result.value.placa;
      document.getElementById('res-nombre').value = result.value.nombre;
      document.getElementById('res-espacio').value = result.value.espacio;
      document.getElementById('res-fecha').value = result.value.fecha;
      document.getElementById('res-hora').value = result.value.hora;
      document.getElementById('form-nueva-reserva').submit();
    }
  });
}
</script>
@endsection