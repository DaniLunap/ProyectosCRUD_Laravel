<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class ProyectoController extends Controller
{
    
    public function listar()
    {
        $proyectos = Proyecto::all();
        return view('proyectos.index', compact('proyectos'));

    }

    public function crear()
    {
        return view('proyectos.crear');
    }

    public function guardar(Request $datos)
    {
        $datos->validate([
            'nombre_proyecto' => 'required',
            'presupuesto' => 'required',
            'estado_proyecto' =>'required',
        ]);

        Proyecto::create($datos->all());
        return redirect()->route('proyectos.lista');
    }

    
    public function eliminar($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->delete();
        return redirect()->route('proyectos.lista');
    }
    public function editar(int $id)
    {
        $proyecto = Proyecto::findOrFail($id);
        return view('proyectos.editar', compact('proyecto'));
    }

    public function actualizar(Request $datos, $id)
    {
        $datos->validate([
            'nombre_proyecto' => 'required',
            'presupuesto' => 'required',
            'estado_proyecto' => 'required',
        ]);
    
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->update($datos->all());
        return redirect()->route('proyectos.lista');
    }

}
