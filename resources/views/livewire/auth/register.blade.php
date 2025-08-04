<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit.prevent="guardarUsuario" class="flex flex-col gap-6">
        <!-- DNI -->
        <flux:input
            wire:model.defer="dni"
            :label="__('Numero de DNI')"
            type="text"
            required
            :placeholder="__('Ingresar numero')"
        />

        <!-- Nombre -->
        <flux:input
            wire:model.defer="name"
            :label="__('Nombre')"
            type="text"
            required
            autocomplete="name"
            :placeholder="__('Nombre Completo')"
        />

        <!-- Correo -->
        <flux:input
            wire:model.defer="email"
            :label="__('Correo electronico')"
            type="email"
            required
            autocomplete="email"
            placeholder="email@example.com"
        />

        <!-- Contraseña -->
        <flux:input
            wire:model.defer="password"
            :label="__('Contraseña')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('xxxxx')"
            viewable
        />

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Registrar cuenta') }}
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
        <span>{{ __('Already have an account?') }}</span>
        <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
    </div>
</div>
