@extends('layouts.parking')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Historial</h1>
        <p class="subtitle">Consulta el registro de entradas, salidas y reservas.</p>
      </div>

      <form method="GET" action="{{ route('parking.historial') }}" style="display:flex; gap:0.5rem; align-items:center;">
        <input type="date" name="desde" value="{{ $desde }}">
        <input type="date" name="hasta" value="{{ $hasta }}">
        <button type="submit" class="btn-gold">Filtrar</button>
      </form>
    </header>

    <section class="panel-card">
      <div class="tabs-bar">
        <button type="button" class="tab-btn active" onclick="cambiarTab('entradas', this)">Entradas</button>
        <button type="button" class="tab-btn" onclick="cambiarTab('salidas', this)">Salidas</button>
        <button type="button" class="tab-btn" onclick="cambiarTab('reservas', this)">Reservas</button>
      </div>

      <!-- TAB ENTRADAS -->
      <div id="tab-entradas" class="tab-panel">
        <table class="parking-table">
          <thead>
            <tr>
              <th>Fecha y hora</th>
              <th>Placa</th>
              <th>Tipo de vehículo</th>
              <th>Espacio</th>
              <th>Usuario</th>
            </tr>
          </thead>
          <tbody>
            @forelse($entradas as $ent)
              <tr>
                <td>{{ \Carbon\Carbon::parse($ent->horaIngreso)->format('d/m/Y - H:i') }}</td>
                <td><strong>{{ $ent->placaVehiculo }}</strong></td>
                <td>{{ $ent->vehiculo->tarifa->tipoVehiculo ?? 'Vehículo' }}</td>
                <td>{{ $ent->numeroEspacio ?? $ent->espacio_numero ?? '-' }}</td>
                <td>{{ $ent->usuario->nombre ?? Auth::user()->name }}</td>
              </tr>
            @empty
              <tr><td colspan="5" style="text-align:center; padding:1rem;">Sin entradas en este rango.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- TAB SALIDAS -->
      <div id="tab-salidas" class="tab-panel" style="display:none;">
        <table class="parking-table">
          <thead>
            <tr>
              <th>Fecha y hora salida</th>
              <th>Placa</th>
              <th>Tipo de vehículo</th>
              <th>Espacio</th>
              <th>Total cobrado</th>
            </tr>
          </thead>
          <tbody>
            @forelse($salidas as $sal)
              <tr>
                <td>{{ \Carbon\Carbon::parse($sal->horaSalida)->format('d/m/Y - H:i') }}</td>
                <td><strong>{{ $sal->placaVehiculo }}</strong></td>
                <td>{{ $sal->vehiculo->tarifa->tipoVehiculo ?? 'Vehículo' }}</td>
                <td>{{ $sal->numeroEspacio ?? $sal->espacio_numero ?? '-' }}</td>
                <td style="color:#34d399; font-weight:700;">${{ number_format($sal->pago->montoTotal ?? 0, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr><td colspan="5" style="text-align:center; padding:1rem;">Sin salidas registradas en este rango.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- TAB RESERVAS -->
      <div id="tab-reservas" class="tab-panel" style="display:none;">
        <table class="parking-table">
          <thead>
            <tr>
              <th>Fecha y hora</th>
              <th>Placa</th>
              <th>Cliente</th>
              <th>Espacio</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            @forelse($reservas as $r)
              <tr>
                <td>{{ isset($r->fechaReserva) ? \Carbon\Carbon::parse($r->fechaReserva)->format('d/m/Y - H:i') : '-' }}</td>
                <td><strong>{{ $r->placaVehiculo ?? '-' }}</strong></td>
                <td>{{ $r->nombreCliente ?? '-' }}</td>
                <td>{{ $r->numeroEspacio ?? '-' }}</td>
                <td>{{ $r->estado ?? '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="5" style="text-align:center; padding:1rem;">Sin reservas registradas.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>

<script>
function cambiarTab(nombre, btn) {
  document.querySelectorAll('.tab-panel').forEach(p => p.style.display = 'none');
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + nombre).style.display = 'block';
  btn.classList.add('active');
}
</script>
@endsection