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
            'name' => 'required|regex:/^[\pL\s]+$/u|max:20',   
            'surname' => 'required|regex:/^[\pL\s]+$/u|max:50',     // Regex para permitir solo letras y espacios, con soporte para caracteres acentuados
            'email' => 'required|email|unique:users,email',
            'department' => 'required|in:DSW,DEW,DPL,IPE,DOR',    //  Validaciones Básicas
            'role' => 'required|in:admin,usuario',
            'password' => ['required', 'confirmed', 'min:8', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
        ], $this->message(), [
            'password' => __('menu.Contraseña')
        ]);

        $datos['password'] = bcrypt($request->password); 


        // PARA COMPROBACIONES -- AQUI IRIA LA DECLARACION DE LA BASE DE DATOS Y SE ELIMINARIA LAS DOS SIGUIENTES LINEAS
        $linea = '"' . $datos['name'] . '";"' . $datos['surname'] . '";"' . $datos['email'] . '";"' . $datos['department'] . "\"\n";
        file_put_contents(storage_path('app/contacto.csv'), $linea, FILE_APPEND);

        //Guardamos en la base de datos.
        User::create($datos);

        // Una vez hecho hace un redirect a la misma pagina
        return redirect()->route('admin.altaUser')->with('success', 'Usuario creado correctamente.');
    }

    public function message()
    {
        return[
            'name.required' => 'El nombre es obligatorio',
            'name.regex' => 'El nombre solo puede contener letras y espacios',
            'name.max' => 'El nombre no puede tener más de 20 caracteres',
            'surname.required' => 'El apellido es obligatorio',
            'surname.regex' => 'El apellido solo puede contener letras y espacios',
            'surname.max' => 'El apellido no puede tener más de 50 caracteres',
            'email.required' => 'El correo electrónico es obligatorio',
            'email.email' => 'El correo electrónico no es válido',
            'email.unique' => 'El correo electrónico ya está registrado',
            'department.required' => 'El departamento es obligatorio',
            'department.in' => 'El departamento debe estar dentro de las opciones dadas',
            'role.required' => 'El rol es obligatorio',
            'role.in' => 'El rol debe ser admin o usuario',
            'password.required' => 'La contraseña es obligatoria',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres',
            'password.regex' => 'La contraseña debe contener al menos una mayúscula y un número',
        ];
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
            'name' => 'required|regex:/^[\pL\s]+$/u|max:20',
            'surname' => 'required|regex:/^[\pL\s]+$/u|max:50',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'department' => 'required|in:DSW,DEW,DPL,IPE,DOR',
            'role' => 'required|in:admin,usuario',
            'password' => ['nullable', 'confirmed', 'min:8', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
        ], $this->message(), [
            'password' => __('menu.Contraseña')
        ]);

        // Actualización
        $user->name = $request->name;
        $user->surname = $request->surname;
        $user->email = $request->email;
        $user->department = $request->department;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()
            ->route('admin.listUser')
            ->with('success', 'Usuario actualizado correctamente.');
    }
}
