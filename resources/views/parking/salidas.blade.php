@extends('layouts.parking')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Registrar salida</h1>
        <p class="subtitle">Liquida el tiempo de permanencia por minuto y libera la celda.</p>
      </div>
    </header>

    <section class="panel-card">
      <div class="table-wrapper">
        <table class="parking-table">
          <thead>
            <tr>
              <th>CELDA</th>
              <th>PLACA</th>
              <th>INGRESO</th>
              <th>MINUTOS</th>
              <th>TARIFA / MIN</th>
              <th>TOTAL ESTIMADO</th>
              <th>ACCIÓN</th>
            </tr>
          </thead>
          <tbody>
            @forelse($movimientosActivos as $mov)
              @php
                $ingreso = \Carbon\Carbon::parse($mov->horaIngreso);
                $minutos = max(1, $ingreso->diffInMinutes(now()));
                $tarifaMin = $mov->vehiculo->tarifa->valorPorHora ?? 0;
                $total = $minutos * $tarifaMin;
                $idMov = $mov->idMovimiento ?? $mov->id;
              @endphp
              <tr>
                <td><strong>{{ $mov->numeroEspacio ?? $mov->espacio_numero ?? '-' }}</strong></td>
                <td>{{ $mov->placaVehiculo }}</td>
                <td>{{ $ingreso->format('d/m/Y h:i a') }}</td>
                <td>{{ $minutos }} min</td>
                <td>${{ number_format($tarifaMin, 0, ',', '.') }}</td>
                <td style="color:#38bdf8; font-weight:700;">${{ number_format($total, 0, ',', '.') }}</td>
                <td>
                  <form action="{{ route('movimientos.checkout', $idMov) }}" method="POST" onsubmit="return confirmarCobro(event, '{{ $mov->placaVehiculo }}', '{{ $minutos }}', '{{ number_format($total, 0, ',', '.') }}')">
                    @csrf
                    <button type="submit" class="btn-danger-sm">Cobrar y Dar Salida</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" style="text-align:center; padding:1.5rem; color:var(--text-muted);">
                  No hay vehículos pendientes de salida en este momento.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>

<script>
function confirmarCobro(e, placa, minutos, total) {
  e.preventDefault();
  const form = e.target;
  Swal.fire({
    title: `Salida vehículo ${placa}`,
    html: `Tiempo transcurrido: <strong>${minutos} min</strong><br>Total a cobrar: <strong style="color:#38bdf8; font-size:1.2rem;">$${total}</strong>`,
    icon: 'info',
    background: '#0f172a',
    color: '#f8fafc',
    showCancelButton: true,
    confirmButtonText: 'Confirmar Pago y Salida',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#10b981'
  }).then((res) => {
    if (res.isConfirmed) form.submit();
  });
  return false;
}
</script>
@endsection