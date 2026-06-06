<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    // Muestra el formulario en la web central
    public function showForm()
    {
        return view('central.register');
    }

    // Procesa el registro del nuevo Blog / Inquilino
    public function register(Request $request)
    {
        // Limpiamos el username quitando espacios y pasándolo a minúsculas
        $request->merge([
            'username' => strtolower(trim($request->username))
        ]);

        $request->validate([
            'username' => 'required|alpha|unique:tenants,id', // Validamos contra el ID del tenant
            'email' => 'required|email',
            'blog_name' => 'required|string|max:100'
        ]);

        // 1. Crear el Tenant (Esto crea la base de datos automáticamente en tu Docker)
        $tenant = Tenant::create([
            'id' => $request->username,
            'email' => $request->email
        ]);

        // 2. Asignar el subdominio local (ej: juanito.localhost)
        $tenant->domains()->create([
            'domain' => $request->username . '.localhost'
        ]);

        // 3. Inicializar las configuraciones estéticas sacando las variables del request primero
        $blogName = $request->blog_name;
        $currentTime = now();

        $tenant->run(function () use ($blogName, $currentTime) {
            DB::table('blog_settings')->insert([
                'blog_name'    => $blogName,
                'author_bio'   => '¡Bienvenidos a mi nuevo blog personal!',
                'bg_color'     => '#ffffff',
                'text_color'   => '#333333',
                'accent_color' => '#007bff',
                'font_family'  => 'sans-serif',
                'created_at'   => $currentTime,
                'updated_at'   => $currentTime
            ]); 
        }); 

        // Redireccionar al dashboard del blog recién creado
        return redirect()->to('http://' . $request->username . '.localhost:8000/dashboard');
    }
}