<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="firstname"
                label="Имя"
                :value="old('firstname')"
                type="text"
                required
                autofocus
                autocomplete="given-name"
            />

            <flux:input
                name="lastname"
                label="Фамилия"
                :value="old('lastname')"
                type="text"
                required
                autofocus
                autocomplete="family-name"
            />

            <flux:input
                name="middlename"
                label="Отчество"
                :value="old('middlename')"
                type="text"
                autofocus
                autocomplete="additional-name"
            />

            <flux:input
                name="tel"
                label="Телефон"
                :value="old('tel')"
                type="text"
                autofocus
                required
                autocomplete="tel"
            />


            <flux:input
                name="login"
                label="Логин"
                :value="old('login')"
                type="text"
                autofocus
                required
                autocomplete="username"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Адрес электронной почты')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Пароль')"
                type="password"
                required
                autocomplete="new-password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Повторите пароль')"
                type="password"
                required
                autocomplete="new-password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Зарегистрироваться') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
