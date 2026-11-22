<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Comprobantepago
 * 
 * @property string $numeroComprobante
 * @property int|null $idPago
 * @property Carbon|null $fechaEmision
 * 
 * @property Pago|null $pago
 *
 * @package App\Models
 */
class Comprobantepago extends Model
{
	protected $table = 'comprobantepago';
	protected $primaryKey = 'numeroComprobante';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idPago' => 'int',
		'fechaEmision' => 'datetime'
	];

	protected $fillable = [
		'idPago',
		'fechaEmision'
	];

	public function pago()
	{
		return $this->belongsTo(Pago::class, 'idPago');
	}
}
