<section id="personal-info" class="dashboard-panel flex flex-col" :class="{ 'max-lg:hidden': security }" aria-labelledby="personal-title">
    <h2 id="personal-title" class="mb-6 flex items-center gap-3 text-xl font-bold tracking-tight text-slate-900 max-lg:sr-only">
        <span class="grid size-10 place-items-center rounded-xl bg-indigo-50 text-indigo-600">
            <svg class="size-6" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21a8 6 0 0 1 16 0"/>
            </svg>
        </span>
        Личные данные
    </h2>

    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
        @csrf
        @method('PATCH')

        <div>
            <x-input-label for="full_name" value="Имя" />
            <x-text-input id="full_name" name="full_name" type="text" class="profile-input"
                          :value="old('full_name', $user->full_name)" required maxlength="255" autocomplete="name" />
            <x-input-error class="mt-1.5" :messages="$errors->get('full_name')" />
        </div>

        <div class="grid min-w-0 gap-3 min-[360px]:grid-cols-2 md:gap-4">
            <div class="min-w-0">
                <x-input-label for="username" value="Логин для входа" />
                <x-text-input id="username" name="username" type="text" class="profile-input"
                              :value="old('username', $user->username)" required maxlength="255"
                              autocomplete="username" autocapitalize="none" spellcheck="false" />
                <x-input-error class="mt-1.5" :messages="$errors->get('username')" />
            </div>
            <div class="min-w-0">
                <x-input-label for="date_birthday" value="Дата рождения" />
                <x-text-input id="date_birthday" name="date_birthday" type="date" class="profile-input"
                              :value="old('date_birthday', $user->date_birthday)" required autocomplete="bday"
                              :max="today()->subDay()->toDateString()" />
                <x-input-error class="mt-1.5" :messages="$errors->get('date_birthday')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" value="Электронная почта" />
            <x-text-input id="email" name="email" type="email" class="profile-input"
                          :value="old('email', $user->email)" required maxlength="255" autocomplete="email"
                          autocapitalize="none" aria-describedby="email-hint" />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />
            <p id="email-hint" class="mt-1.5 text-xs leading-5 text-slate-500">Для восстановления пароля</p>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                @if (session('status') === 'verification-link-sent')
                    <p role="status" class="mt-2 text-sm text-emerald-700">Письмо для подтверждения отправлено.</p>
                @else
                    <button form="send-verification" class="min-h-11 text-sm font-medium text-indigo-600 hover:underline">
                        Отправить письмо для подтверждения почты
                    </button>
                @endif
            @endif
        </div>

        <button type="submit" class="profile-submit">Сохранить изменения</button>
    </form>
</section>
