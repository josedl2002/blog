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
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'string', 'email', 'max:255', 'unique:interesados,correo'],
            'telefono' => ['required', 'string', 'max:50'],
            'representa_empresa' => ['nullable', 'boolean'],
            'nombres_empresa' => ['nullable', 'required_if:representa_empresa,1,true', 'string', 'max:255'],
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

        return redirect()->back();
    }
}
