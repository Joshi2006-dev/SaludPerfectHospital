{{--
    Layout de Autenticación Simple

    Este layout se utiliza para páginas relacionadas con la autenticación
    (login, registro, recuperación de contraseña, etc.). Envuelve el contenido 
    en una estructura visual mínima, sin sidebar ni navegación principal.

    Parámetros:
    - $title (opcional): Título de la página que puede ser mostrado por el layout.

    Uso:
    <x-layouts.auth.simple :title="'Iniciar Sesión'">
        <!-- Formulario de login, etc. -->
    </x-layouts.auth.simple>
--}}

<x-layouts.auth.simple :title="$title ?? null">
    {{ $slot }}
</x-layouts.auth.simple>
