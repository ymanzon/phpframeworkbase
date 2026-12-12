<!-- Contacto -->
<section class="contact-section section-space" id="contacto">
    <div class="container contact-layout">
        <div class="contact-copy reveal">
            <span class="eyebrow">05 — HABLEMOS</span>
            <h2>El siguiente capítulo puede <em>comenzar aquí.</em></h2>
            <p>Cuéntanos qué estás buscando. Nos encantará ayudarte a encontrar un espacio que tenga sentido para ti.</p>
            <div class="contact-details">
                <div><span>ESCRÍBENOS</span><a href="mailto:{{ config('inmobiliaria.correo') }}">{{ config('inmobiliaria.correo') }}</a></div>
                <div><span>LLÁMANOS</span><a href="tel:{{ str_replace(' ', '', config('inmobiliaria.telefono')) }}">{{ config('inmobiliaria.telefono') }}</a></div>
                <div><span>VISÍTANOS</span><p>{{ config('inmobiliaria.direccion') }}</p></div>
            </div>
        </div>

        <form class="contact-form reveal" id="contactForm" method="POST" action="{{ route('contacto.enviar') }}">
            @csrf
            <input type="hidden" name="origen" value="contacto">
            <span class="eyebrow">FORMULARIO DE CONTACTO</span>
            @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
            @endif
            <label class="form-field">
                <span>Nombre completo</span>
                <input type="text" name="nombre" value="{{ old('nombre') }}" required maxlength="100" placeholder="Tu nombre">
                @error('nombre')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <label class="form-field">
                <span>Correo electrónico</span>
                <input type="email" name="correo" value="{{ old('correo') }}" required maxlength="150" placeholder="nombre@correo.com">
                @error('correo')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <label class="form-field">
                <span>Teléfono</span>
                <input type="tel" name="telefono" value="{{ old('telefono') }}" maxlength="30" placeholder="+52">
                @error('telefono')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <label class="form-field">
                <span>¿Qué tienes en mente?</span>
                <textarea name="mensaje" rows="4" required maxlength="1000" placeholder="Cuéntanos qué tipo de propiedad estás buscando...">{{ old('mensaje') }}</textarea>
                @error('mensaje')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <button class="button button-dark button-block" type="submit">Enviar mensaje <i class="bi bi-arrow-up-right"></i></button>
            <p class="form-feedback" aria-live="polite"></p>
            <small>Al enviar aceptas nuestro <a href="{{ route('aviso-privacidad') }}">aviso de privacidad</a>.</small>
        </form>
    </div>
</section>
