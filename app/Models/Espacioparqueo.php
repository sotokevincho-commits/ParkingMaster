<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Espacioparqueo
 * 
 * @property string $numero
 * @property string $nombreParqueadero
 * @property string|null $tipoVehiculo
 * @property string|null $estado
 * 
 * @property Parqueadero $parqueadero
 * @property Tarifa|null $tarifa
 * @property Collection|Movimiento[] $movimientos
 * @property Collection|Reserva[] $reservas
 *
 * @package App\Models
 */
class Espacioparqueo extends Model
{
	protected $table = 'espacioparqueo';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'tipoVehiculo',
		'estado',
		'numero',
		'nombreParqueadero'
	];

	public function parqueadero()
	{
		return $this->belongsTo(Parqueadero::class, 'nombreParqueadero');
	}

	public function tarifa()
	{
		return $this->belongsTo(Tarifa::class, 'tipoVehiculo');
	}

	public function movimientos()
	{
		return $this->hasMany(Movimiento::class, 'numeroEspacio');
	}

	public function reservas()
	{
		return $this->hasMany(Reserva::class, 'numeroEspacio');
	}
}
