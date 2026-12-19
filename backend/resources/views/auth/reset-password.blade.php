<x-password-recovery
    title="Новый пароль"
    description="Придумайте пароль для входа в FinanceApp и введите его дважды."
    :action="route('password.store')"
    submit="Сохранить пароль"
>
    <x-slot:icon>
        <rect x="4.5" y="10" width="15" height="11" rx="2.5"/>
        <path d="M8 10V7a4 4 0 1 1 8 0v3m-4 4.5v2"/>
    </x-slot:icon>

    <input type="hidden" name="token" value="{{ $token }}">
    <x-input-error :messages="$errors->get('token')" role="alert" />

    <div>
        <x-input-label for="email" value="Электронная почта" />
        <x-text-input id="email" name="email" type="email" class="mt-2 block min-h-12 w-full rounded-xl"
                      :value="is_string(old('email')) ? old('email') : $email" required
                      autocomplete="email" autocapitalize="none" maxlength="255" aria-describedby="email-error" />
        <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" role="alert" />
    </div>

    <div>
        <x-input-label for="password" value="Новый пароль" />
        <x-text-input id="password" name="password" type="password" class="mt-2 block min-h-12 w-full rounded-xl"
                      required minlength="8" autocomplete="new-password" aria-describedby="password-hint password-error" />
        <p class="mt-1.5 text-sm text-gray-500" id="password-hint">Не менее 8 символов</p>
        <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2" role="alert" />
    </div>

    <div>
        <x-input-label for="password_confirmation" value="Повторите пароль" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                      class="mt-2 block min-h-12 w-full rounded-xl" required minlength="8" autocomplete="new-password" />
    </div>
</x-password-recovery>
