<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Reporte
 * 
 * @property int $idReporte
 * @property int|null $idUsuario
 * @property string $tipo
 * @property Carbon|null $fechaGeneracion
 * @property string|null $periodo
 * 
 * @property Usuario|null $usuario
 *
 * @package App\Models
 */
class Reporte extends Model
{
	protected $table = 'reporte';
	protected $primaryKey = 'idReporte';
	public $timestamps = false;

	protected $casts = [
		'idUsuario' => 'int',
		'fechaGeneracion' => 'datetime'
	];

	protected $fillable = [
		'idUsuario',
		'tipo',
		'fechaGeneracion',
		'periodo'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'idUsuario');
	}
}
