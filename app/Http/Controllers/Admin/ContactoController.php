<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Interesado;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index(Request $request)
    {
        $query = Interesado::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
            });
        }

        if ($estado = $request->get('estado')) {
            $query->where('leido', $estado === 'leido');
        }

        if ($empresa = $request->get('empresa')) {
            $query->where('representa_empresa', $empresa === 'si');
        }

        $interesados = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Interesado::count(),
            'no_leidos' => Interesado::where('leido', false)->count(),
            'leidos' => Interesado::where('leido', true)->count(),
            'con_empresa' => Interesado::where('representa_empresa', true)->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            $estado = $request->get('estado');
            $empresa = $request->get('empresa');
            return response()->json([
                'html' => view('admin.contactos.partials.listing', compact('interesados', 'stats', 'estado', 'empresa'))->render(),
            ]);
        }

        $estado = $request->get('estado');
        $empresa = $request->get('empresa');
        return view('admin.contactos.index', compact('interesados', 'stats', 'estado', 'empresa'));
    }

    public function toggleLeido(Interesado $interesado)
    {
        $interesado->update([
            'leido' => !$interesado->leido,
            'leido_at' => !$interesado->leido ? now() : null,
        ]);

        // Recargar datos para el listado actualizado
        $query = Interesado::query();
        $search = request()->get('search');
        $estado = request()->get('estado');
        $empresa = request()->get('empresa');
        
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
            });
        }
        if ($estado) {
            $query->where('leido', $estado === 'leido');
        }
        if ($empresa) {
            $query->where('representa_empresa', $empresa === 'si');
        }
        $interesados = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Interesado::count(),
            'no_leidos' => Interesado::where('leido', false)->count(),
            'leidos' => Interesado::where('leido', true)->count(),
            'con_empresa' => Interesado::where('representa_empresa', true)->count(),
        ];

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $interesado->leido ? 'Marcado como leído' : 'Marcado como no leído',
                'html' => view('admin.contactos.partials.listing', compact('interesados', 'stats', 'estado', 'empresa'))->render(),
            ]);
        }

        return back()->with('success', $interesado->leido ? 'Marcado como leído' : 'Marcado como no leído');
    }

    public function destroy(Interesado $interesado)
    {
        $interesado->delete();

        // Recargar datos para el listado actualizado
        $query = Interesado::query();
        $search = request()->get('search');
        $estado = request()->get('estado');
        $empresa = request()->get('empresa');
        
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
            });
        }
        if ($estado) {
            $query->where('leido', $estado === 'leido');
        }
        if ($empresa) {
            $query->where('representa_empresa', $empresa === 'si');
        }
        $interesados = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Interesado::count(),
            'no_leidos' => Interesado::where('leido', false)->count(),
            'leidos' => Interesado::where('leido', true)->count(),
            'con_empresa' => Interesado::where('representa_empresa', true)->count(),
        ];

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Contacto eliminado',
                'html' => view('admin.contactos.partials.listing', compact('interesados', 'stats', 'estado', 'empresa'))->render(),
            ]);
        }

        return back()->with('success', 'Contacto eliminado correctamente');
    }
}