{{-- 
    Componente de Layout Principal con Barra Lateral (Sidebar)

    Este layout envuelve el contenido principal de una página dentro del diseño general 
    de la aplicación, incluyendo la barra lateral de navegación proporcionada por 
    <x-layouts.app.sidebar> y un slot para contenido dinámico en <flux:main>.

    Parámetros:
    - $title (opcional): Título que será pasado al layout del sidebar.

    Uso:
    <x-layouts.app.sidebar :title="'Nombre de la página'">
        <!-- Contenido aquí -->
    </x-layouts.app.sidebar>
--}}
<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts.app.sidebar>
