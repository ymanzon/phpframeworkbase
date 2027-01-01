<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\AsignadorLead;
use App\Services\NotificadorLead;
use Illuminate\Http\Request;

/**
 * POST /api/leads — crea un lead desde el asistente (InterIACore) u otro
 * canal externo. Asigna agente y avisa por los canales configurados,
 * igual que el formulario público. Protegido con throttle en la ruta y
 * honeypot opcional (campo 'sitio_web' debe venir vacío).
 */
class LeadsController extends Controller
{
    public function store(Request $request)
    {
        if ($request->filled('sitio_web')) {
            // Honeypot: respondemos ok sin guardar nada.
            return response()->json(['success' => true, 'mensaje' => 'Lead recibido.']);
        }

        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:30',
            'correo' => 'nullable|email|max:150',
            'mensaje' => 'nullable|string|max:2000',
            'resumen' => 'nullable|string|max:2000',
            'inmueble_id' => 'nullable|integer|exists:inmuebles,id',
            'origen' => 'nullable|string|max:50',
        ]);

        if (empty($data['telefono']) && empty($data['correo'])) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Se necesita teléfono o correo para contactar al prospecto.',
            ], 422);
        }

        $lead = Lead::create([
            'nombre' => $data['nombre'],
            'telefono' => $data['telefono'] ?? null,
            'correo' => $data['correo'] ?? null,
            'mensaje' => $data['mensaje'] ?? $data['resumen'] ?? 'Contacto desde el asistente.',
            'inmueble_id' => $data['inmueble_id'] ?? null,
            'origen' => $data['origen'] ?? 'asistente',
        ]);

        AsignadorLead::asignar($lead);
        NotificadorLead::enviar($lead);

        return response()->json([
            'success' => true,
            'mensaje' => 'Lead recibido. Un agente te contactará en breve.',
            'lead_id' => $lead->id,
        ], 201);
    }
}
