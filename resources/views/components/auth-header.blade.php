@props([
    'title',        {{-- Título principal que será mostrado como encabezado --}}
    'description',  {{-- Descripción secundaria debajo del título --}}
])

{{-- Contenedor principal: columna centrada horizontalmente --}}
<div class="flex w-full flex-col text-center">
    
    {{-- Componente de encabezado grande (tamaño XL) que muestra el título --}}
    <flux:heading size="xl">{{ $title }}</flux:heading>
    
    {{-- Componente de subtítulo que muestra la descripción --}}
    <flux:subheading>{{ $description }}</flux:subheading>
</div>
