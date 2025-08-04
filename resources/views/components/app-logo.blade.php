{{--
    Bloque: Logo con Nombre del Proyecto

    Descripción:
    Muestra el ícono del logo dentro de un contenedor cuadrado con colores adaptativos
    al tema (claro u oscuro), seguido por el nombre del proyecto en texto truncado.

    Estructura:
    - Div principal: icono del logo centrado, fondo con color de acento.
    - Segundo div: nombre del proyecto alineado a la izquierda con estilo semibold.

    Dependencias:
    - <x-app-logo-icon />: Componente que renderiza el SVG del logo del proyecto.
--}}
<div class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
    <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
</div>
<div class="ms-1 grid flex-1 text-start text-sm">
    <span class="mb-0.5 truncate leading-tight font-semibold">Laravel Starter Kit</span>
</div>
