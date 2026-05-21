<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Archivo;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;

Route::get('/crear-sesion', function () {
    session([
        'nombre' => 'Miguel',
        'rol' => 'admin',
    ]);
    return "Sesion Creada";

});
//Leer la sesión
Route::get('/leer-sesion', function () {
    $nombre = session('nombre');
    $rol = session('rol');
    return "Nombre: $nombre, Rol: $rol";
});
//Eliminar la sesión
Route::get('/eliminar-sesion', function () {
    session()->forget('nombre');
    session()->forget('rol');
    return "Sesion Eliminada";
});
//Cerrar la sesión completamente
Route::get('/cerrar-sesion', function () {
    session()->flush();
    return "Sesion Cerrada";
});
//Crear una cookie
Route::get('/crear-cookie', function () {
    Cookie::queue('usuario', 'Miguel', 60); // La cookie durará 60 minutos
    return "Cookie Creada";
});
//Leer la cookie
Route::get('/leer-cookie', function () {
    $usuario = Cookie::get('usuario');
    return "Usuario en Cookie: $usuario";
});
//Eliminar la cookie
Route::get('/eliminar-cookie', function () {
    Cookie::queue(Cookie::forget('usuario'));
    return "Cookie Eliminada";
});

// Ruta para mostrar el formulario de login
Route::get('/login', function () {
    return '
        <h1>Login</h1>
        <form method="POST" action="/login">
            ' . csrf_field() . '
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="test@example.com"><br>
            <label for="password">Contraseña:</label><br>
            <input type="password" id="password" name="password" value="password"><br><br>
            <button type="submit">Iniciar Sesión</button>
        </form>
    ';
});

// Ruta para procesar el login
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    // Aquí deberías verificar las credenciales contra tu base de datos
    // Por simplicidad, usaremos credenciales hardcodeadas
    if ($credentials['email'] === 'test@example.com' && $credentials['password'] === 'password') {
        session(['user_id' => 1, 'user_name' => 'Usuario Prueba']);
        return redirect('/dashboard');
    }
    return "Credenciales incorrectas. Inténtalo de nuevo.";
});

Route::get('/dashboard', function () {
    if (!session('user_id')) {
        return redirect('/login');
    }
    return "Has ingresado correctamente. Bienvenido, " . session('user_name') . "! <a href=\"/logout\">Cerrar sesión</a>";
});

Route::get('/logout', function () {
    session()->forget('user_id');
    session()->forget('user_name');
    return redirect('/login');
});
