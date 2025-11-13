<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SimpleAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Si ya envió formulario y pasó, dejamos pasar
        if ($request->session()->get('estadisticas_auth', false)) {
            return $next($request);
        }

        // Si el request es POST con credenciales
        if ($request->isMethod('post')) {
            $users = explode(',', env('SIMPLE_AUTH_USERS'));
            $password = env('SIMPLE_AUTH_PASSWORD');

            $user = $request->input('user');
            $pass = $request->input('password');

            if (in_array($user, $users) && $pass === $password) {
                $request->session()->put('estadisticas_auth', true);
                return redirect('/estadisticas');
            }

            return back()->withErrors(['login' => 'Usuario o contraseña incorrectos']);
        }

        // Si no envió nada, mostramos el formulario
        return response()->view('estadisticas-login');
    }
}
