<?php

namespace App\Http\Controllers;

use App\Mail\contactoEmail;
use App\Models\Interesado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactoController extends Controller
{
    /**
     * Muestra la vista de contacto.
     */
    public function index()
    {
        return view('contacto');
    }

    /**
     * Registra un nuevo interesado desde el formulario de contacto y envía un correo de confirmación.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:100'],
            'apellido' => ['required', 'string', 'min:2', 'max:100'],
            'correo' => ['required', 'string', 'email', 'max:150', 'unique:interesados,correo'],
            'telefono' => ['required', 'string', 'min:7', 'max:20'],
            'representa_empresa' => ['nullable', 'boolean'],
            'nombres_empresa' => ['nullable', 'required_if:representa_empresa,1,true', 'string', 'min:2', 'max:150'],
        ], [
            'nombre.required' => 'Por favor, ingresa tu nombre.',
            'nombre.min' => 'El nombre debe tener al menos :min caracteres.',
            'apellido.required' => 'Por favor, ingresa tu apellido.',
            'apellido.min' => 'El apellido debe tener al menos :min caracteres.',
            'correo.required' => 'Por favor, ingresa tu correo electrónico.',
            'correo.email' => 'Por favor, introduce un correo electrónico válido.',
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'telefono.required' => 'Por favor, ingresa tu número de teléfono.',
            'telefono.min' => 'El teléfono debe tener al menos :min dígitos.',
            'nombres_empresa.required_if' => 'Por favor, ingresa el nombre de la empresa.',
            'nombres_empresa.min' => 'El nombre de la empresa debe tener al menos :min caracteres.',
        ]);

        $representaEmpresa = $request->boolean('representa_empresa');

        $interesado = Interesado::create([
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'correo' => $validated['correo'],
            'telefono' => $validated['telefono'],
            'representa_empresa' => $representaEmpresa,
            'nombres_empresa' => $representaEmpresa ? ($validated['nombres_empresa'] ?? null) : null,
        ]);

        // Enviar correo de confirmación
        Mail::to($interesado->correo)->send(new contactoEmail($interesado));

        return redirect()->back()->with('contacto_success', true);
    }
}
