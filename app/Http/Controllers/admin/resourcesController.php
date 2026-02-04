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

    public function listResources()
    {
        return view('admin.listResources');
    }
}
