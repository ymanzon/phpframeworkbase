{{-- Asistente InterIACore (plus opcional): se enciende/apaga por configuración.
     INTERIACORE_WIDGET_ACTIVO=true|false y INTERIACORE_WIDGET_CLAVE=ic_pub_...
     en el .env. Apagado = no se carga ningún script en la página. --}}
@if(config('inmobiliaria.interiacore.widget_activo') && config('inmobiliaria.interiacore.widget_clave'))
<script src="{{ config('inmobiliaria.interiacore.widget_url') }}" data-clave="{{ config('inmobiliaria.interiacore.widget_clave') }}" defer></script>
@endif
