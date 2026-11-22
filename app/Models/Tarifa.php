<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tarifa
 * 
 * @property string $tipoVehiculo
 * @property float $valorPorHora
 * 
 * @property Collection|Espacioparqueo[] $espacioparqueos
 * @property Collection|Movimiento[] $movimientos
 * @property Collection|Vehiculo[] $vehiculos
 *
 * @package App\Models
 */
class Tarifa extends Model
{
	protected $table = 'tarifa';
	protected $primaryKey = 'tipoVehiculo';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'valorPorHora' => 'float'
	];

	protected $fillable = [
		'valorPorHora'
	];

	public function espacioparqueos()
	{
		return $this->hasMany(Espacioparqueo::class, 'tipoVehiculo');
	}

	public function movimientos()
	{
		return $this->hasMany(Movimiento::class, 'tipoVehiculoTarifa');
	}

	public function vehiculos()
	{
		return $this->hasMany(Vehiculo::class, 'tipo');
	}
}
