<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\User;

/**
 * Asigna cada lead a un agente según config('inmobiliaria.leads.asignacion')
 * (LEADS_ASIGNACION en .env):
 * - 'propiedad' (defecto): si el inmueble tiene agente responsable, va con
 *   él; si no, round robin entre agentes.
 * - 'round_robin': siempre reparte en turno entre agentes.
 * - 'ninguna': no asigna; todo queda en la bandeja general.
 * Round robin: agentes con rol 'agente' (si no hay, administradores),
 * eligiendo al que menos leads tiene asignados; empate, el de menor id.
 */
class AsignadorLead
{
    public static function asignar(Lead $lead): ?User
    {
        $modo = config('inmobiliaria.leads.asignacion', 'propiedad');

        if ($modo === 'ninguna') {
            return null;
        }

        $agente = null;

        if ($modo === 'propiedad' && $lead->inmueble_id) {
            $agente = $lead->inmueble?->agente;
        }

        $agente ??= self::siguienteEnTurno();

        if ($agente) {
            $lead->update(['agente_id' => $agente->id]);
            $lead->setRelation('agente', $agente);
        }

        return $agente;
    }

    protected static function siguienteEnTurno(): ?User
    {
        foreach (['agente', 'administrador'] as $rol) {
            $candidatos = User::whereHas('roles', fn ($q) => $q->where('nombre', $rol))
                ->orderBy('id')
                ->get();

            if ($candidatos->isEmpty()) {
                continue;
            }

            $conteos = Lead::whereIn('agente_id', $candidatos->pluck('id'))
                ->selectRaw('agente_id, COUNT(*) as total')
                ->groupBy('agente_id')
                ->pluck('total', 'agente_id');

            return $candidatos->sortBy(fn (User $u) => [$conteos[$u->id] ?? 0, $u->id])->first();
        }

        return null;
    }
}
