<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class resourcesController extends Controller
{
    //
    public function altaResources()
    {
        return view('admin.altaResources');
    }

    public function storeResources(Request $request)
    {
        // Validamos los datos recibidos
        $validate = $request->validate([
            'nombreRecurso' => 'required|string|max:20',
            'cantidad' => 'required|integer',
            'tipoRecurso' => 'required|in:Aula,Portatiles,RealidadVirtual',    //  Validaciones Básicas
        ]);

        //Base de datos
        
        return redirect()->route('admin.altaResources')->with('success', 'Recurso añadido correctamente.');


        // PERSONALIZAR MENSAJES
        
    }
    public function messageResources()
    {
        return[
            'nombreRecurso.required' => 'El nombre del recurso es obligatorio',
            'nombreRecurso.string' => 'El nombre del recurso debe ser texto',
            'nombreRecurso.max' => 'El nombre del recurso no puede tener más de 20 caracteres',
            'cantidad.required' => 'La cantidad es obligatoria',
            'cantidad.integer' => 'La cantidad debe ser un número entero',
            'tipoRecurso.required' => 'El tipo de recurso es obligatorio',
            'tipoRecurso.in' => 'El tipo de recurso debe estar entre las opciones dadas',
        ];
    }
    public function listResources()
    {
        return view('admin.listResources');
    }
}
