<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Pago
 * 
 * @property int $idPago
 * @property int|null $idMovimiento
 * @property float $monto
 * @property Carbon|null $fecha
 * @property string $metodoPago
 * 
 * @property Movimiento|null $movimiento
 * @property Collection|Comprobantepago[] $comprobantepagos
 *
 * @package App\Models
 */
class Pago extends Model
{
	protected $table = 'pago';
	protected $primaryKey = 'idPago';
	public $timestamps = false;

	protected $casts = [
		'idMovimiento' => 'int',
		'monto' => 'float',
		'fecha' => 'datetime'
	];

	protected $fillable = [
		'idMovimiento',
		'monto',
		'fecha',
		'metodoPago'
	];

	public function movimiento()
	{
		return $this->belongsTo(Movimiento::class, 'idMovimiento');
	}

	public function comprobantepagos()
	{
		return $this->hasMany(Comprobantepago::class, 'idPago');
	}
}
