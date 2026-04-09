<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;

class resourcesController extends Controller
{
    //
    public function altaResources()
    {
        return view('admin.altaResources');
    }

    public function editResource($id){
        $resource = Resource::findOrFail($id);
        return view('admin.editResource', compact('resource'));
    }

    public function update(Request $request, $id)
    {
        $resource = Resource::findOrFail($id);

        // Validación
        $validate = $request->validate([
            'nombreRecurso' => 'required|string|max:20',
            'cantidad' => 'required|integer',
            'tipoRecurso' => 'required|in:Aula,Portatiles,RealidadVirtual',    //  Validaciones Básicas
        ]);

        // Actualización
        $resource->nombreRecurso = $request->nombreRecurso;
        $resource->cantidad = $request->cantidad;
        $resource->tipoRecurso = $request->tipoRecurso;

        $resource->save();

        return redirect()
            ->route('admin.listResources')
            ->with('success', 'Recurso actualizado correctamente.');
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
        Resource::create($validate);    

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
        $resources = Resource::all();
        return view('admin.listResources', compact('resources'));
    }

    public function destroy($id){
        $resource = Resource::findOrFail($id);
        $resource->delete();
        return redirect()->route('admin.listResources')->with('success', 'Recurso eliminado con éxito.');
    }
}
