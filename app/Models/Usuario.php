<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Usuario
 * 
 * @property int $idUsuario
 * @property int|null $id_rol
 * @property string $nombre
 * @property int $documento
 * @property string $contrasena
 * @property string $correo
 * @property int|null $telefono
 * 
 * @property Rol|null $rol
 * @property Collection|Notificacion[] $notificacions
 * @property Collection|Reporte[] $reportes
 * @property Collection|Reserva[] $reservas
 * @property Collection|Vehiculo[] $vehiculos
 *
 * @package App\Models
 */
class Usuario extends Model
{
	protected $table = 'usuario';
	protected $primaryKey = 'idUsuario';
	public $timestamps = false;

	protected $casts = [
		'id_rol' => 'int',
		'documento' => 'int',
		'telefono' => 'int'
	];

	protected $fillable = [
		'id_rol',
		'nombre',
		'documento',
		'contrasena',
		'correo',
		'telefono'
	];

	public function rol()
	{
		return $this->belongsTo(Rol::class, 'id_rol');
	}

	public function notificacions()
	{
		return $this->hasMany(Notificacion::class, 'idUsuario');
	}

	public function reportes()
	{
		return $this->hasMany(Reporte::class, 'idUsuario');
	}

	public function reservas()
	{
		return $this->hasMany(Reserva::class, 'idUsuario');
	}

	public function vehiculos()
	{
		return $this->hasMany(Vehiculo::class, 'idUsuario');
	}
}
