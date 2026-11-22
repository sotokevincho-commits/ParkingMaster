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
}