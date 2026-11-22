<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Movimiento
 * 
 * @property int $idMovimiento
 * @property string|null $placaVehiculo
 * @property string|null $numeroEspacio
 * @property string|null $nombreParqueadero
 * @property string|null $tipoVehiculoTarifa
 * @property Carbon $horaIngreso
 * @property Carbon|null $horaSalida
 * @property float|null $tarifaCalculada
 * 
 * @property Vehiculo|null $vehiculo
 * @property Espacioparqueo|null $espacioparqueo
 * @property Tarifa|null $tarifa
 * @property Collection|Pago[] $pagos
 *
 * @package App\Models
 */
class Movimiento extends Model
{
	protected $table = 'movimiento';
	protected $primaryKey = 'idMovimiento';
	public $timestamps = false;

	protected $casts = [
		'horaIngreso' => 'datetime',
		'horaSalida' => 'datetime',
		'tarifaCalculada' => 'float'
	];

	protected $fillable = [
		'placaVehiculo',
		'numeroEspacio',
		'nombreParqueadero',
		'tipoVehiculoTarifa',
		'horaIngreso',
		'horaSalida',
		'tarifaCalculada'
	];

	public function vehiculo()
	{
		return $this->belongsTo(Vehiculo::class, 'placaVehiculo');
	}

	public function espacioparqueo()
	{
		return $this->belongsTo(Espacioparqueo::class, 'numeroEspacio')
					->where('espacioparqueo.numero', '=', 'movimiento.numeroEspacio')
					->where('espacioparqueo.nombreParqueadero', '=', 'movimiento.nombreParqueadero');
	}

	public function tarifa()
	{
		return $this->belongsTo(Tarifa::class, 'tipoVehiculoTarifa');
	}

	public function pagos()
	{
		return $this->hasMany(Pago::class, 'idMovimiento');
	}
}
