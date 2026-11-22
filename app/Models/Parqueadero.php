<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Parqueadero
 * 
 * @property string $nombre
 * @property int $capacidadTotal
 * 
 * @property Collection|Espacioparqueo[] $espacioparqueos
 *
 * @package App\Models
 */
class Parqueadero extends Model
{
	protected $table = 'parqueadero';
	protected $primaryKey = 'nombre';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'capacidadTotal' => 'int'
	];

	protected $fillable = [
		'capacidadTotal'
	];

	public function espacioparqueos()
	{
		return $this->hasMany(Espacioparqueo::class, 'nombreParqueadero');
	}
}
