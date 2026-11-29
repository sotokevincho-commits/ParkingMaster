<?php

namespace App\Http\Controllers;

use App\Models\Espacioparqueo;
use App\Models\Movimiento;
use App\Models\Pago;
use App\Models\Tarifa;
use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ParkingController extends Controller
{
    public function index()
    {
        $espacios = Espacioparqueo::orderBy('nombreParqueadero')
            ->orderBy('numero')
            ->get();

        $tarifas = Tarifa::all();

        $movimientosActivos = Movimiento::with(['vehiculo', 'tarifa'])
            ->whereNull('horaSalida')
            ->orderByDesc('horaIngreso')
            ->get();

        $recaudoHoy = Pago::whereDate('fecha', Carbon::today())->sum('monto');

        return view('parking.dashboard', compact(
            'espacios',
            'tarifas',
            'movimientosActivos',
            'recaudoHoy'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa'   => 'required|string|max:10',
            'tipo'    => 'required|string|exists:tarifa,tipoVehiculo',
            'espacio' => 'required|string',
            'marca'   => 'nullable|string|max:50',
            'color'   => 'nullable|string|max:30',
        ]);

        $placa = strtoupper(trim($request->placa));

        $yaIngresado = Movimiento::where('placaVehiculo', $placa)
            ->whereNull('horaSalida')
            ->exists();

        if ($yaIngresado) {
            return back()->with('error', "El vehículo con placa {$placa} ya tiene un ingreso activo.");
        }

        [$numeroEspacio, $nombreParqueadero] = array_pad(explode('|', $request->espacio, 2), 2, null);

        $espacio = Espacioparqueo::where('numero', $numeroEspacio)
            ->where('nombreParqueadero', $nombreParqueadero)
            ->first();

        if (!$espacio || strtolower((string) $espacio->estado) === 'ocupado') {
            return back()->with('error', 'La celda seleccionada no existe o ya se encuentra ocupada.');
        }

        DB::transaction(function () use ($request, $placa, $espacio) {
            $vehiculo = Vehiculo::find($placa);
            if (!$vehiculo) {
                $vehiculo = new Vehiculo();
                $vehiculo->placa = $placa;
            }
            $vehiculo->tipo = $request->tipo;
            if ($request->filled('marca')) {
                $vehiculo->marca = trim($request->marca);
            }
            if ($request->filled('color')) {
                $vehiculo->color = trim($request->color);
            }
            $vehiculo->save();

            Movimiento::create([
                'placaVehiculo'      => $placa,
                'numeroEspacio'      => $espacio->numero,
                'nombreParqueadero'  => $espacio->nombreParqueadero,
                'tipoVehiculoTarifa' => $request->tipo,
                'horaIngreso'        => Carbon::now(),
            ]);

            Espacioparqueo::where('numero', $espacio->numero)
                ->where('nombreParqueadero', $espacio->nombreParqueadero)
                ->update(['estado' => 'Ocupado']);
        });

        return redirect()
            ->route('parking.dashboard')
            ->with('success', "Ingreso registrado: {$placa} en celda {$espacio->numero}.");
    }

    public function checkout(Request $request, $idMovimiento)
    {
        $request->validate([
            'metodoPago' => 'required|string|max:40',
        ]);

        $movimiento = Movimiento::with('tarifa')->findOrFail($idMovimiento);

        if ($movimiento->horaSalida !== null) {
            return back()->with('error', 'Este movimiento ya fue liquidado anteriormente.');
        }

        $horaSalida = Carbon::now();
        // Calcular minutos transcurridos redondeando hacia arriba (mínimo 1 minuto)
        $minutos = max(1, (int) ceil($movimiento->horaIngreso->diffInSeconds($horaSalida, false) / 60));

        // Se toma el valor registrado en la tabla tarifa como tarifa por minuto
        $valorMinuto = $movimiento->tarifa ? $movimiento->tarifa->valorPorHora : 0;
        $totalPagar = $minutos * $valorMinuto;

        DB::transaction(function () use ($movimiento, $horaSalida, $totalPagar, $request) {
            $movimiento->horaSalida = $horaSalida;
            $movimiento->tarifaCalculada = $totalPagar;
            $movimiento->save();

            Pago::create([
                'idMovimiento' => $movimiento->idMovimiento,
                'monto'        => $totalPagar,
                'fecha'        => $horaSalida,
                'metodoPago'   => $request->metodoPago,
            ]);

            Espacioparqueo::where('numero', $movimiento->numeroEspacio)
                ->where('nombreParqueadero', $movimiento->nombreParqueadero)
                ->update(['estado' => 'Disponible']);
        });

        $montoFormateado = number_format($totalPagar, 0, ',', '.');

        return redirect()
            ->route('parking.dashboard')
            ->with('success', "Salida registrada ({$movimiento->placaVehiculo} - {$minutos} min). Total cobrado: \${$montoFormateado}.");
    }

    public function update(Request $request, $idMovimiento)
    {
        $request->validate([
            'placa' => 'required|string|max:10',
            'marca' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:30',
        ]);

        $movimiento = Movimiento::findOrFail($idMovimiento);
        $nuevaPlaca = strtoupper(trim($request->placa));

        if ($nuevaPlaca !== $movimiento->placaVehiculo) {
            $ocupada = Movimiento::where('placaVehiculo', $nuevaPlaca)
                ->whereNull('horaSalida')
                ->exists();

            if ($ocupada) {
                return back()->with('error', "La placa {$nuevaPlaca} ya tiene otro ingreso activo.");
            }
        }

        DB::transaction(function () use ($movimiento, $nuevaPlaca, $request) {
            $vehiculo = Vehiculo::find($nuevaPlaca);
            if (!$vehiculo) {
                $vehiculo = new Vehiculo();
                $vehiculo->placa = $nuevaPlaca;
                $vehiculo->tipo = $movimiento->tipoVehiculoTarifa;
            }
            $vehiculo->marca = $request->marca ?: $vehiculo->marca;
            $vehiculo->color = $request->color ?: $vehiculo->color;
            $vehiculo->save();

            $movimiento->placaVehiculo = $nuevaPlaca;
            $movimiento->save();
        });

        return redirect()
            ->route('parking.dashboard')
            ->with('success', "Registro actualizado a la placa {$nuevaPlaca}.");
    }

    public function destroy($idMovimiento)
    {
        $movimiento = Movimiento::findOrFail($idMovimiento);

        DB::transaction(function () use ($movimiento) {
            Espacioparqueo::where('numero', $movimiento->numeroEspacio)
                ->where('nombreParqueadero', $movimiento->nombreParqueadero)
                ->update(['estado' => 'Disponible']);

            $movimiento->delete();
        });

        return redirect()
            ->route('parking.dashboard')
            ->with('success', "Ingreso #{$idMovimiento} anulado y celda {$movimiento->numeroEspacio} liberada.");
    }
    public function espacios()
    {
        $espacios = Espacioparqueo::orderBy('numero')->get();
        $tarifas = Tarifa::all();
        $parqueaderos = \App\Models\Parqueadero::all();
        $activos = Movimiento::whereNull('horaSalida')->get();

        $detallesPorEspacio = [];
        foreach ($activos as $mov) {
            $num = $mov->numeroEspacio ?? $mov->espacio_numero ?? '';
            $ingreso = Carbon::parse($mov->horaIngreso);
            $minutos = max(1, $ingreso->diffInMinutes(now()));
            $horas = intdiv($minutos, 60);
            $minsRest = $minutos % 60;

            $detallesPorEspacio[$num] = [
                'idMovimiento' => $mov->idMovimiento ?? $mov->id,
                'placa'        => $mov->placaVehiculo,
                'tipo'         => $mov->vehiculo->tarifa->tipoVehiculo ?? 'Vehículo',
                'cliente'      => $mov->usuario->nombre ?? ($mov->vehiculo->marca ?? 'Cliente General'),
                'fecha'        => $ingreso->format('d/m/Y'),
                'hora'         => $ingreso->format('h:i a'),
                'tiempo'       => ($horas > 0 ? "{$horas} h " : '') . "{$minsRest} min",
                'minutos'      => $minutos,
            ];
        }

        return view('parking.espacios', compact('espacios', 'detallesPorEspacio', 'tarifas', 'parqueaderos'));
    }

    public function storeEspacio(Request $request)
    {
        $request->validate([
            'numero'            => 'required|string|max:20',
            'nombreParqueadero' => 'required|string|max:100',
            'tipoVehiculo'      => 'nullable|string|max:50',
            'estado'            => 'required|in:Disponible,Ocupado,Reservado',
        ]);

        $numero = strtoupper(trim($request->numero));
        $parqueadero = trim($request->nombreParqueadero);

        $existe = Espacioparqueo::where('numero', $numero)
            ->where('nombreParqueadero', $parqueadero)
            ->exists();

        if ($existe) {
            return back()->with('error', "El espacio {$numero} ya existe en {$parqueadero}.");
        }

        $espacio = new Espacioparqueo();
        $espacio->numero = $numero;
        $espacio->nombreParqueadero = $parqueadero;
        $espacio->tipoVehiculo = $request->tipoVehiculo ?: null;
        $espacio->estado = $request->estado;
        $espacio->save();

        return back()->with('success', "Espacio {$numero} creado correctamente.");
    }

    public function cambiarEstadoEspacio(Request $request, $numero)
    {
        $request->validate([
            'estado'            => 'required|in:Disponible,Ocupado,Reservado',
            'nombreParqueadero' => 'nullable|string|max:100',
        ]);

        $query = Espacioparqueo::where('numero', $numero);

        if ($request->filled('nombreParqueadero')) {
            $query->where('nombreParqueadero', $request->nombreParqueadero);
        }

        $query->update(['estado' => $request->estado]);

        return back()->with('success', "Estado del espacio {$numero} actualizado a {$request->estado}.");
    }

    public function entradas()
    {
        $tarifas = Tarifa::all();
        $espaciosDisponibles = Espacioparqueo::whereRaw('LOWER(estado) = ?', ['disponible'])
            ->orderBy('numero')
            ->get();

        $ultimasEntradas = Movimiento::orderByDesc('horaIngreso')
            ->limit(8)
            ->get();

        return view('parking.entradas', compact('tarifas', 'espaciosDisponibles', 'ultimasEntradas'));
    }

    public function salidas()
    {
        $movimientosActivos = Movimiento::whereNull('horaSalida')
            ->orderBy('horaIngreso')
            ->get();

        return view('parking.salidas', compact('movimientosActivos'));
    }

    public function reservas()
    {
        $espaciosDisponibles = Espacioparqueo::whereRaw('LOWER(estado) = ?', ['disponible'])
            ->orderBy('numero')
            ->get();

        $reservas = Schema::hasTable('reserva')
            ? DB::table('reserva')->orderByDesc('idReserva')->get()
            : collect();

        return view('parking.reservas', compact('reservas', 'espaciosDisponibles'));
    }

    public function storeReserva(Request $request)
    {
        $request->validate([
            'placa'   => 'required|string|max:15',
            'nombre'  => 'required|string|max:100',
            'espacio' => 'required|string|max:20',
            'fecha'   => 'required|date',
            'hora'    => 'required',
        ]);

        if (Schema::hasTable('reserva')) {
            DB::table('reserva')->insert([
                'placaVehiculo' => strtoupper(trim($request->placa)),
                'nombreCliente' => trim($request->nombre),
                'numeroEspacio' => $request->espacio,
                'fechaReserva'  => $request->fecha . ' ' . $request->hora,
                'estado'        => 'Activo',
            ]);
        }

        Espacioparqueo::where('numero', $request->espacio)->update(['estado' => 'Reservado']);

        return back()->with('success', 'Reserva creada y celda marcada como Reservada.');
    }

    public function updateReservaEstado(Request $request, $id)
    {
        $request->validate(['estado' => 'required|in:Activo,Pendiente,Cancelada']);

        if (Schema::hasTable('reserva')) {
            $reserva = DB::table('reserva')->where('idReserva', $id)->first();
            DB::table('reserva')->where('idReserva', $id)->update(['estado' => $request->estado]);

            if ($reserva && $request->estado === 'Cancelada' && isset($reserva->numeroEspacio)) {
                Espacioparqueo::where('numero', $reserva->numeroEspacio)->update(['estado' => 'Disponible']);
            }
        }

        return back()->with('success', 'Estado de la reserva actualizado.');
    }

    public function historial(Request $request)
    {
        $desde = $request->input('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->input('hasta', now()->toDateString());

        $entradas = Movimiento::whereDate('horaIngreso', '>=', $desde)
            ->whereDate('horaIngreso', '<=', $hasta)
            ->orderByDesc('horaIngreso')
            ->get();

        $salidas = Movimiento::whereNotNull('horaSalida')
            ->whereDate('horaSalida', '>=', $desde)
            ->whereDate('horaSalida', '<=', $hasta)
            ->orderByDesc('horaSalida')
            ->get();

        $reservas = Schema::hasTable('reserva')
            ? DB::table('reserva')->orderByDesc('idReserva')->get()
            : collect();

        return view('parking.historial', compact('entradas', 'salidas', 'reservas', 'desde', 'hasta'));
    }

    public function configuracion()
    {
        $tarifas = Tarifa::all();
        $totalEspacios = Espacioparqueo::count();
        return view('parking.configuracion', compact('tarifas', 'totalEspacios'));
    }

    public function updateTarifa(Request $request, $id)
    {
        $request->validate([
            'valorPorHora' => 'required|numeric|min:0',
        ]);

        $tarifa = Tarifa::findOrFail($id);
        $tarifa->valorPorHora = $request->valorPorHora;
        $tarifa->save();

        return back()->with('success', "Tarifa por minuto de {$tarifa->tipoVehiculo} actualizada.");
    }
}