{{--
    Componente: Flash Temporal (con Alpine.js y Livewire)

    Muestra un mensaje temporal (tipo "Guardado.") cuando se dispara un evento Livewire.

    Parámetros:
    - $on: Nombre del evento Livewire que activará la visibilidad del mensaje.

    Comportamiento:
    - Al recibir el evento Livewire especificado, el mensaje se muestra durante 2 segundos
      con transición de opacidad y luego se oculta automáticamente.

    Uso típico:
    <x-flash-message on="datos-guardados">Guardado correctamente</x-flash-message>
--}}

@props([
    'on',
])

<div
    x-data="{ shown: false, timeout: null }"
    x-init="@this.on('{{ $on }}', () => { clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000); })"
    x-show.transition.out.opacity.duration.1500ms="shown"
    x-transition:leave.opacity.duration.1500ms
    style="display: none"
    {{ $attributes->merge(['class' => 'text-sm']) }}
>
    {{ $slot->isEmpty() ? __('Saved.') : $slot }}
</div>
