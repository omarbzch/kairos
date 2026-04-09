<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        $user = $request->user();

        // Si es una petición AJAX (como desde React)
        if ($request->wantsJson()) {
            return response()->json([
                'two_factor' => false,
                'user' => $user,
                'redirect' => $user->role === 'admin' ? route('admin.dashboard') : '/dashboard',
            ]);
        }

        // Si es una petición normal (formulario Blade)
        return $user->role === 'admin' 
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended('/dashboard');
    }
}
