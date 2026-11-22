<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Reserva
 * 
 * @property int $idReserva
 * @property int|null $idUsuario
 * @property string|null $numeroEspacio
 * @property string|null $nombreParqueadero
 * @property Carbon $fechaHora
 * @property string|null $estado
 * 
 * @property Usuario|null $usuario
 * @property Espacioparqueo|null $espacioparqueo
 *
 * @package App\Models
 */
class Reserva extends Model
{
	protected $table = 'reserva';
	protected $primaryKey = 'idReserva';
	public $timestamps = false;

	protected $casts = [
		'idUsuario' => 'int',
		'fechaHora' => 'datetime'
	];

	protected $fillable = [
		'idUsuario',
		'numeroEspacio',
		'nombreParqueadero',
		'fechaHora',
		'estado'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'idUsuario');
	}

	public function espacioparqueo()
	{
		return $this->belongsTo(Espacioparqueo::class, 'numeroEspacio')
					->where('espacioparqueo.numero', '=', 'reserva.numeroEspacio')
					->where('espacioparqueo.nombreParqueadero', '=', 'reserva.nombreParqueadero');
	}
}
