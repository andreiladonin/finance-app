<section id="account-removal" class="flex flex-col gap-3 px-1 py-2 sm:flex-row sm:items-center sm:justify-between lg:col-span-2"
         :class="{ 'max-lg:hidden': !security }" aria-labelledby="remove-title">
    <div>
        <h2 id="remove-title" class="font-semibold text-slate-800">Удаление аккаунта</h2>
        <p class="mt-1 text-sm text-slate-500">После удаления восстановить данные не получится.</p>
    </div>
    <button type="button" aria-controls="confirm-user-deletion" aria-haspopup="dialog"
            x-on:click="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-4 text-sm font-medium text-red-600 hover:bg-red-50">
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 6h18M9 6V3h6v3M5 6l1 13a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-13M10 10v7m4-7v7"/>
        </svg>
        Удалить аккаунт
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->any()" maxWidth="md" focusable>
        <form method="POST" action="{{ route('profile.destroy') }}" role="dialog" aria-modal="true" aria-labelledby="remove-question"
              class="profile-form p-5 sm:p-7" x-effect="if (!show) $el.reset()">
            @csrf
            @method('DELETE')

            <div>
                <h2 id="remove-question" class="text-xl font-bold text-slate-900">Удалить аккаунт?</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Кошельки, операции и цели будут удалены навсегда. Для подтверждения введи текущий пароль.
                </p>
            </div>

            <div>
                <x-input-label for="delete_password" value="Текущий пароль" />
                <x-text-input id="delete_password" name="password" type="password" required
                              class="profile-input" autocomplete="current-password" :autofocus="$errors->userDeletion->any()" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" role="alert" />
            </div>

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" @click="$dispatch('close')" class="min-h-11 rounded-xl px-5 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                    Отмена
                </button>
                <button type="submit" class="min-h-11 rounded-xl bg-red-600 px-5 text-sm font-semibold text-white hover:bg-red-700">
                    Удалить навсегда
                </button>
            </div>
        </form>
    </x-modal>
</section>
