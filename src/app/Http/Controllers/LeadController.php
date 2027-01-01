<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use App\Services\AsignadorLead;
use App\Services\NotificadorLead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    // Formulario público (sección de contacto y ficha de propiedad).
    // Guarda el lead, avisa por los canales configurados y regresa
    // con mensaje de éxito. Si un canal falla, el lead queda guardado.
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:150',
            'telefono' => 'nullable|string|max:30',
            'mensaje' => 'required|string|max:1000',
            'inmueble_id' => 'nullable|exists:inmuebles,id',
            'origen' => 'nullable|string|max:50',
        ]);

        $lead = Lead::create($data);

        AsignadorLead::asignar($lead);
        NotificadorLead::enviar($lead);

        return back()->with('success', 'Gracias por escribirnos, ' . $lead->nombre . '. Te contactaremos pronto.');
    }

    // Panel: bandeja de leads, los más recientes primero.
    public function index()
    {
        $leads = Lead::with(['inmueble', 'agente'])->latest()->paginate(20);
        $agentes = User::whereHas('roles', fn ($q) => $q->whereIn('nombre', ['agente', 'administrador']))
            ->orderBy('name')->get();

        return view('leads.index', compact('leads', 'agentes'));
    }

    // Reasigna el lead a otro agente (solo administrador, ver ruta).
    public function reasignar(Request $request, Lead $lead)
    {
        abort_unless($request->user()?->esAdministrador(), 403);

        $data = $request->validate([
            'agente_id' => 'nullable|exists:users,id',
        ]);

        $lead->update(['agente_id' => $data['agente_id'] ?? null]);

        return back()->with('success', 'Lead reasignado.');
    }

    // Marca un lead como leído.
    public function marcarLeido(Lead $lead)
    {
        $lead->update(['leido' => true]);

        return back()->with('success', 'Lead marcado como leído.');
    }

    // Elimina un lead de la bandeja (spam o ya atendido).
    public function destroy(Lead $lead)
    {
        $lead->delete();

        return back()->with('success', 'Lead eliminado.');
    }
}
