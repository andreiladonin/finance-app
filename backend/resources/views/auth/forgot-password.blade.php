<x-password-recovery
    :title="session('status') ? 'Проверьте почту' : 'Забыли пароль?'"
    :description="session('status') ?? 'Укажите почту, которую использовали при регистрации. Мы отправим ссылку для смены пароля.'"
    :action="route('password.email')"
    :submit="session('status') ? 'Отправить ещё раз' : 'Отправить ссылку'"
>
    <x-slot:icon>
        <rect x="2.5" y="4.5" width="19" height="15" rx="3"/>
        <path d="m3 6 7.7 5.8a2.2 2.2 0 0 0 2.6 0L21 6"/>
    </x-slot:icon>

    <div>
        <x-input-label for="email" value="Электронная почта" />
        <x-text-input id="email" name="email" type="email" class="mt-2 block min-h-12 w-full rounded-xl"
                      :value="is_string(old('email')) ? old('email') : ''" placeholder="name@example.com"
                      autocomplete="email" autocapitalize="none" maxlength="255" required
                      :autofocus="! session('status')" aria-describedby="email-error" />
        <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" role="alert" />
    </div>

    @if (session('status'))
        <p class="text-sm leading-5 text-gray-600">
            Если письма нет, проверьте папку «Спам». Повторный запрос доступен через минуту.
        </p>
    @endif
</x-password-recovery>
