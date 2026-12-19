<nav aria-label="Основные разделы" class="mobile-navigation lg:hidden">
    <div class="grid grid-cols-5">
        <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m3 10 8-7a1.6 1.6 0 0 1 2 0l8 7v9a2 2 0 0 1-2 2h-5v-7h-4v7H5a2 2 0 0 1-2-2z"/>
            </svg>
            Главная
        </a>
        <a href="{{ route('transactions.index') }}" @if(request()->routeIs('transactions.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 7h17l-4-4M21 17H4l4 4"/>
            </svg>
            Операции
        </a>
        <a href="{{ route('wallets.index') }}" @if(request()->routeIs('wallets.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M19 8V5a2 2 0 0 0-2.4-2L5 5.5a2.5 2.5 0 0 0-2 2.4V18a3 3 0 0 0 3 3h13a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2H3m18 4h-4a2.5 2.5 0 0 0 0 5h4"/>
            </svg>
            Кошельки
        </a>
        <a href="{{ route('categories.index') }}" @if(request()->routeIs('categories.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="2"/>
                <rect x="14" y="3" width="7" height="7" rx="2"/>
                <rect x="3" y="14" width="7" height="7" rx="2"/>
                <rect x="14" y="14" width="7" height="7" rx="2"/>
            </svg>
            Категории
        </a>
        <a href="{{ route('goals.index') }}" @if(request()->routeIs('goals.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21 12a9 9 0 1 1-9-9m4.5 9a4.5 4.5 0 1 1-4.5-4.5m0 4.5 5-5m0 0V4l3-2v3h3l-3 2z"/>
            </svg>
            Цели
        </a>
    </div>
</nav>
