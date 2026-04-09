<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'department' => 'required|in:DSW,DEW',
            'role' => 'required|in:admin,usuario',
        ]);

        $datos['password'] = bcrypt('password'); // Default password


        // PARA COMPROBACIONES -- AQUI IRIA LA DECLARACION DE LA BASE DE DATOS Y SE ELIMINARIA LAS DOS SIGUIENTES LINEAS
        $linea = '"' . $datos['name'] . '";"' . $datos['surname'] . '";"' . $datos['email'] . '";"' . $datos['department'] . "\"\n";
        file_put_contents(storage_path('app/contacto.csv'), $linea, FILE_APPEND);

        //Guardamos en la base de datos.
        User::create($datos);

        // Una vez hecho hace un redirect a la misma pagina
        return redirect()->route('admin.altaUser')->with('success', 'Usuario creado correctamente.');

        // PERSONALIZAR MENSAJES
    }

    public function listUser()
    {
        $users = User::all();
        return view('admin.listUser', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.editUser', compact('user'));
    }

    public function destroy($id)
    {

        if (Auth::id() == $id) {
            return redirect()->route('admin.listUser')
                ->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.listUser')
            ->with('success', 'Usuario eliminado con éxito');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validación
        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'department' => 'required|string|max:255',
            'role' => 'required|in:admin,usuario',
        ]);

        // Actualización
        $user->name = $request->name;
        $user->surname = $request->surname;
        $user->email = $request->email;
        $user->department = $request->department;
        $user->role = $request->role;

        $user->save();

        return redirect()
            ->route('admin.listUser')
            ->with('success', 'Usuario actualizado correctamente.');
    }
}
