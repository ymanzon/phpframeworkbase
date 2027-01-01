@extends('layouts.dashboard')

@section('title', 'Leads - Sistema de Inmuebles')
@section('page-title', 'Leads')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-0">
                <h5 class="card-title mb-0">
                    <i class="fas fa-inbox me-2"></i>
                    Bandeja de Leads
                </h5>
                <small class="text-muted">Mensajes del formulario de contacto y de las fichas de propiedad. Los avisos llegan por {{ implode(' y ', config('inmobiliaria.leads.canales', ['correo'])) }}.</small>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Nombre</th>
                                <th>Contacto</th>
                                <th>Propiedad</th>
                                <th>Agente asignado</th>
                                <th>Mensaje</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leads as $lead)
                            <tr>
                                <td>{{ $lead->created_at->format('d/m/Y H:i') }}</td>
                                <td><strong>{{ $lead->nombre }}</strong></td>
                                <td>
                                    {{ $lead->correo }}
                                    @if($lead->telefono)<br><small class="text-muted">{{ $lead->telefono }}</small>@endif
                                </td>
                                <td>{{ $lead->inmueble ? $lead->inmueble->nombre : '—' }}</td>
                                <td>
                                    {{ $lead->agente?->name ?: 'Sin asignar' }}
                                    @if(auth()->user()?->esAdministrador())
                                    <form method="POST" action="{{ route('leads.reasignar', $lead) }}" class="mt-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="agente_id" class="form-select form-select-sm" onchange="this.form.submit()" title="Reasignar agente">
                                            <option value="">Sin asignar</option>
                                            @foreach($agentes as $agente)
                                            <option value="{{ $agente->id }}" @selected($lead->agente_id === $agente->id)>{{ $agente->name }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                    @endif
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($lead->mensaje, 80) }}</td>
                                <td>
                                    @if($lead->leido)
                                    <span class="badge bg-success">Leído</span>
                                    @else
                                    <span class="badge bg-warning text-dark">Nuevo</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-outline-primary btn-sm" title="Ver mensaje completo"
                                            data-bs-toggle="modal" data-bs-target="#leadModal{{ $lead->id }}">
                                        <i class="fas fa-eye"></i> Ver
                                    </button>
                                    @unless($lead->leido)
                                    <form method="POST" action="{{ route('leads.marcar-leido', $lead) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-success btn-sm" title="Marcar como leído">
                                            <i class="fas fa-check"></i> Leído
                                        </button>
                                    </form>
                                    @endunless
                                    <form method="POST" action="{{ route('leads.destroy', $lead) }}" class="d-inline"
                                          onsubmit='return confirm(@js('¿Eliminar el lead de ' . $lead->nombre . '? Esta acción no se puede deshacer.'))'>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar lead">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Aún no hay leads. Cuando alguien llene el formulario de contacto, aparecerá aquí.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $leads->links() }}
                {{-- Detalle completo de cada lead (botón Ver) --}}
                @foreach($leads as $lead)
                <div class="modal fade" id="leadModal{{ $lead->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $lead->nombre }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-muted mb-3">
                                    {{ $lead->created_at->format('d/m/Y H:i') }}
                                    @if($lead->leido)
                                    <span class="badge bg-success ms-2">Leído</span>
                                    @else
                                    <span class="badge bg-warning text-dark ms-2">Nuevo</span>
                                    @endif
                                </p>
                                <p class="mb-1"><strong>Correo:</strong> <a href="mailto:{{ $lead->correo }}">{{ $lead->correo }}</a></p>
                                @if($lead->telefono)
                                @php
                                    $telWhats = preg_replace('/\D/', '', $lead->telefono);
                                    if (strlen($telWhats) === 10) { $telWhats = '52' . $telWhats; }
                                @endphp
                                <p class="mb-1"><strong>Teléfono:</strong> <a href="tel:{{ $lead->telefono }}">{{ $lead->telefono }}</a>
                                    · <a href="https://wa.me/{{ $telWhats }}" target="_blank" rel="noopener">WhatsApp</a></p>
                                @endif
                                @if($lead->inmueble)
                                <p class="mb-1"><strong>Propiedad:</strong>
                                    <a href="{{ url('inmueble/detail/' . $lead->inmueble->id) }}" target="_blank" rel="noopener">{{ $lead->inmueble->nombre }}</a></p>
                                @endif
                                @if($lead->origen)
                                <p class="mb-1"><strong>Origen:</strong> {{ $lead->origen }}</p>
                                @endif
                                <hr>
                                <p class="mb-0">{!! nl2br(e($lead->mensaje)) !!}</p>
                            </div>
                            <div class="modal-footer">
                                @unless($lead->leido)
                                <form method="POST" action="{{ route('leads.marcar-leido', $lead) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-check"></i> Marcar como leído
                                    </button>
                                </form>
                                @endunless
                                <form method="POST" action="{{ route('leads.destroy', $lead) }}" class="d-inline"
                                      onsubmit='return confirm(@js('¿Eliminar el lead de ' . $lead->nombre . '? Esta acción no se puede deshacer.'))'>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </form>
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</div>
@endsection
