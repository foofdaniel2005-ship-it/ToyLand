<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="lastname"
                label="Фамилия"
                :value="old('lastname')"
                type="text"
                required
                autofocus
                autocomplete="family-name"
                placeholder="Иванов" />

            <flux:input
                name="firstname"
                label="Имя"
                :value="old('firstname')"
                type="text"
                required
                autocomplete="given-name"
                placeholder="Иван" />

            <flux:input
                name="middlename"
                label="Отчество"
                :value="old('middlename')"
                type="text"
                autocomplete="additional-name"
                placeholder="Иванович" />

            <flux:input
                name="tel"
                label="Телефон"
                :value="old('tel')"
                type="tel"
                required
                autocomplete="tel"
                placeholder="+7 900 123-45-67" />

            <flux:input
                name="email"
                label="Адрес электронной почты"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="ivanov@example.com" />

            <flux:input
                name="login"
                label="Логин"
                description="Латинские буквы, цифры, «-» и «_»"
                :value="old('login')"
                type="text"
                required
                autocomplete="username"
                placeholder="ivanov" />

            <flux:input
                name="password"
                label="Пароль"
                type="password"
                required
                autocomplete="new-password"
                placeholder="••••••••"
                viewable />

            <flux:input
                name="password_confirmation"
                label="Повторите пароль"
                type="password"
                required
                autocomplete="new-password"
                placeholder="••••••••"
                viewable />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Create account') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>