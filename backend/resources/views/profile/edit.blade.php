<x-layout title="Профиль — FinanceApp">
    @php
        $displayName = $user->full_name ?: $user->username;
        $initials = str($displayName)->squish()->explode(' ')->take(2)
            ->map(fn (string $word): string => mb_substr($word, 0, 1))->implode('');
        $securityActive = $errors->updatePassword->any() || $errors->userDeletion->any() || session('status') === 'password-updated';
    @endphp

    <div class="mx-auto max-w-5xl max-lg:min-h-[calc(100svh-10rem)]" x-data="{ security: @js($securityActive) }">
        <div class="mb-3 flex items-center justify-between md:mb-5">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 md:text-3xl">Профиль</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="inline-flex min-h-11 items-center gap-2 rounded-xl px-3 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5m6-13 5 5-5 5m5-5H9"/>
                    </svg>
                    Выйти
                </button>
            </form>
        </div>

        <div class="relative isolate flex items-center gap-4 overflow-hidden rounded-[22px] bg-gradient-to-br from-[#3038b9] via-indigo-600 to-blue-500 px-5 py-5 text-white shadow-md shadow-indigo-200/60 sm:gap-5 sm:p-7">
            <svg aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 -z-10 h-full w-3/4 opacity-60 sm:w-2/3" viewBox="0 0 600 150" preserveAspectRatio="none" fill="none">
                @for ($line = 0; $line < 23; $line++)
                    <path d="M0 165 C230 {{ 174 - $line * 7 }} 310 {{ -85 + $line * 11 }} 620 {{ 44 - $line * 4 }}"
                          stroke="#c7f3ff" stroke-opacity=".38" stroke-width=".85"/>
                @endfor
            </svg>

            <div class="grid size-14 shrink-0 place-items-center rounded-full border-4 border-white/30 bg-indigo-50 bg-clip-padding text-xl font-bold text-indigo-700 ring-1 ring-white/40 sm:size-[76px] sm:text-2xl" aria-hidden="true">
                {{ mb_strtoupper($initials) }}
            </div>
            <div class="flex min-w-0 flex-1 flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-5">
                <div class="min-w-0">
                    <p class="line-clamp-2 text-lg font-bold leading-6 tracking-tight [overflow-wrap:anywhere] sm:text-2xl" title="{{ $displayName }}">{{ $displayName }}</p>
                    <p class="truncate text-sm text-indigo-100 sm:mt-1">{{ '@'.$user->username }}</p>
                </div>
                @if ($user->created_at)
                    <p class="flex shrink-0 items-center gap-1.5 text-xs text-blue-50 sm:rounded-xl sm:bg-indigo-950/20 sm:px-4 sm:py-2.5 sm:text-sm">
                        <svg aria-hidden="true" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <rect x="3" y="5" width="18" height="16" rx="3"/>
                            <path d="M7 3v4m10-4v4M3 10h18"/>
                        </svg>
                        С нами с {{ $user->created_at->translatedFormat('j F Y') }}
                    </p>
                @endif
            </div>
        </div>

        <div class="profile-switch mt-4 grid grid-cols-2 rounded-2xl bg-slate-200/70 p-1 lg:hidden"
             role="group" aria-label="Разделы профиля" x-cloak>
            <button type="button" @click="security = false" :aria-pressed="!security" aria-controls="personal-info">
                Личные данные
            </button>
            <button type="button" @click="security = true" :aria-pressed="security" aria-controls="password-settings account-removal">
                Безопасность
            </button>
        </div>

        @if (in_array(session('status'), ['profile-updated', 'password-updated'], true))
            <div role="status" class="mt-4 flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
                </svg>
                {{ session('status') === 'profile-updated' ? 'Данные профиля сохранены' : 'Пароль изменён' }}
            </div>
        @endif

        <div class="mt-4 grid gap-4 lg:mt-6 lg:grid-cols-2 lg:gap-6">
            @include('profile.partials.update-profile-information-form')
            @include('profile.partials.update-password-form')
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-layout>
