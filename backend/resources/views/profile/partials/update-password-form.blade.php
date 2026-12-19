<section id="password-settings" class="dashboard-panel flex flex-col" :class="{ 'max-lg:hidden': !security }" aria-labelledby="password-title">
    <h2 id="password-title" class="mb-6 flex items-center gap-3 text-xl font-bold tracking-tight text-slate-900 max-lg:sr-only">
        <span class="grid size-10 place-items-center rounded-xl bg-teal-50 text-teal-700">
            <svg class="size-6" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 2 8 3v6c0 5-4 9-8 11-4-2-8-6-8-11V5z"/>
                <path d="m8.5 12 2.5 2.5 5-5"/>
            </svg>
        </span>
        Безопасность
    </h2>

    <form method="POST" action="{{ route('password.update') }}" class="profile-form">
        @csrf
        @method('PUT')

        @foreach ([
            'current_password' => 'Текущий пароль',
            'password' => 'Новый пароль',
            'password_confirmation' => 'Повторите новый пароль',
        ] as $field => $label)
            <div x-data="{ visible: false }">
                <div class="flex flex-wrap items-center justify-between gap-x-2">
                    <x-input-label for="update_{{ $field }}" :value="$label" />
                    @if ($field === 'password')
                        <span class="text-xs text-slate-500" id="new-password-hint">От 8 символов</span>
                    @endif
                </div>
                <div class="relative mt-1.5">
                    <x-text-input id="update_{{ $field }}" :name="$field" type="password" required
                                  class="profile-input pr-12" x-bind:type="visible ? 'text' : 'password'"
                                  :minlength="$field === 'current_password' ? null : 8"
                                  :aria-describedby="$field === 'password' ? 'new-password-hint' : null"
                                  :autocomplete="$field === 'current_password' ? 'current-password' : 'new-password'" />
                    <button type="button" @click="visible = !visible" :aria-pressed="visible"
                            aria-label="Показать пароль в поле «{{ $label }}»" aria-controls="update_{{ $field }}" x-cloak
                            class="absolute inset-y-0 right-0 grid w-12 place-items-center rounded-xl text-slate-500 hover:text-indigo-600 aria-pressed:text-indigo-600">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path x-show="visible" d="M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get($field)" class="mt-1.5" />
            </div>
        @endforeach

        <button type="submit" class="profile-submit">Изменить пароль</button>
    </form>
</section>
