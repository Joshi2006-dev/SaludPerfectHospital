    <x-layouts.app :title="__('Dashboard')">
            {{-- Contenedor principal con espaciado, bordes redondeados y diseño flexible --}}
        <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
                    {{-- Grid de 3 columnas en pantallas medianas, con altura mínima automática por fila --}}
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            {{-- Condición: Si el usuario tiene rol 'Tecnico' --}}
                @role('Tecnico')
                    <a href="{{ route('tecnico.panel') }}" class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 hover:ring-4 hover:ring-indigo-500 transition cursor-pointer block">
                                        {{-- Patrón decorativo de fondo --}} 
                    <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
                                           {{-- Texto superpuesto en el centro --}}
                        <div class="relative z-10 p-4 text-center font-bold text-lg text-indigo-600">Panel Técnico</div>
                    </a>
                @else
                                {{-- Tarjeta bloqueada si no tiene el rol --}}
                    <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 opacity-50 cursor-not-allowed">
                        <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
                        <div class="relative z-10 p-4 text-center font-bold text-gray-500">Panel Técnico (Acceso denegado)</div>
                    </div>
                @endrole
            {{-- Tarjeta vacía decorativa (puede ser futura funcionalidad) --}}
                <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                    <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
                </div>
            {{-- Otra tarjeta decorativa vacía --}}
                <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                    <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
                </div>

            </div>
                    {{-- Sección inferior ocupando todo el alto restante --}}

            <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        </div>
    </x-layouts.app>
