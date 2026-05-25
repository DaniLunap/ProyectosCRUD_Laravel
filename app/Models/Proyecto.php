<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    //
    protected $table = 'proyectos';

    public $timestamps = false;

    protected $fillable = ['id', 'nombre_proyecto', 'presupuesto', 'estado_proyecto'];
}
