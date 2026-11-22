<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Notificacion
 * 
 * @property int $idNotificacion
 * @property int|null $idUsuario
 * @property string|null $tipo
 * @property string $mensaje
 * @property Carbon|null $fecha
 * 
 * @property Usuario|null $usuario
 *
 * @package App\Models
 */
class Notificacion extends Model
{
	protected $table = 'notificacion';
	protected $primaryKey = 'idNotificacion';
	public $timestamps = false;

	protected $casts = [
		'idUsuario' => 'int',
		'fecha' => 'datetime'
	];

	protected $fillable = [
		'idUsuario',
		'tipo',
		'mensaje',
		'fecha'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'idUsuario');
	}
}
