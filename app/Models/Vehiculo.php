<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Vehiculo
 * 
 * @property string $placa
 * @property int|null $idUsuario
 * @property string $tipo
 * @property string|null $marca
 * @property string|null $color
 * 
 * @property Usuario|null $usuario
 * @property Tarifa $tarifa
 * @property Collection|Movimiento[] $movimientos
 *
 * @package App\Models
 */
class Vehiculo extends Model
{
	protected $table = 'vehiculo';
	protected $primaryKey = 'placa';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idUsuario' => 'int'
	];

	protected $fillable = [
		'idUsuario',
		'tipo',
		'marca',
		'color'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'idUsuario');
	}

	public function tarifa()
	{
		return $this->belongsTo(Tarifa::class, 'tipo');
	}

	public function movimientos()
	{
		return $this->hasMany(Movimiento::class, 'placaVehiculo');
	}
}
