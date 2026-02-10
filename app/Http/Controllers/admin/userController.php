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
            'name' => 'required|regex:/^[\pL\s]+$/u|max:20',   
            'surname' => 'required|regex:/^[\pL\s]+$/u|max:50',     // Regex para permitir solo letras y espacios, con soporte para caracteres acentuados
            'email' => 'required|email|unique:users,email',
            'departament' => 'required|in:DSW,DEW,DPL,IPE,DOR',    //  Validaciones Básicas
        ]);


        // PARA COMPROBACIONES -- AQUI IRIA LA DECLARACION DE LA BASE DE DATOS Y SE ELIMINARIA LAS DOS SIGUIENTES LINEAS
        $linea = '"' . $datos['name'] . '";"' . $datos['surname'] . '";"' . $datos['email']. '";"' . $datos['departament'] . "\"\n";
        file_put_contents(storage_path('app/contacto.csv'), $linea, FILE_APPEND);

        // Una vez hecho hace un redirect a la misma pagina
        return redirect()->route('admin.altaUser')->with('success', 'Usuario creado correctamente.');
    }

    public function message()
    {
        return[
            'nombre.required' => 'El nombre es obligatorio',
            'nombre.regex' => 'El nombre solo puede contener letras y espacios',
            'nombre.max' => 'El nombre no puede tener más de 20 caracteres',
            'surname.required' => 'El apellido es obligatorio',
            'surname.regex' => 'El apellido solo puede contener letras y espacios',
            'surname.max' => 'El apellido no puede tener más de 50 caracteres',
            'email.required' => 'El correo electrónico es obligatorio',
            'email.email' => 'El correo electrónico no es válido',
            'email.unique' => 'El correo electrónico ya está registrado',
            'departament.required' => 'El departamento es obligatorio',
            'departament.in' => 'El departamento debe estar dentro de las opciones dadas',
        ];
    }

    public function listUser()
    {
        return view('admin.listUser');
    }
}
