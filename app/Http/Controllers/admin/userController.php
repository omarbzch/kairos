<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class userController extends Controller
{
    // Funcion para mostrar la vista de Alta de Usuarios
    public function altaUser()
    {
        return view('admin.altaUser');
    }

     public function store(Request $request)
    {
        // Validamos los datos recibidos
        $datos = $request->validate([
            'name' => 'required|string|max:20',
            'surname' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'departament' => 'required|in:DSW,DEW',    //  Validaciones Básicas
        ]);


        // PARA COMPROBACIONES -- AQUI IRIA LA DECLARACION DE LA BASE DE DATOS Y SE ELIMINARIA LAS DOS SIGUIENTES LINEAS
        $linea = '"' . $datos['name'] . '";"' . $datos['surname'] . '";"' . $datos['email']. '";"' . $datos['departament'] . "\"\n";
        file_put_contents(storage_path('app/contacto.csv'), $linea, FILE_APPEND);

        // Una vez hecho hace un redirect a la misma pagina
        return redirect()->route('admin.altaUser')->with('success', 'Usuario creado correctamente.');

        // PERSONALIZAR MENSAJES
    }

    public function listUser()
    {
        return view('admin.listUser');
    }
}
