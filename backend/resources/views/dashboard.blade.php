<x-layout title="Дашборд - FinanceApp">

    <div class="max-md:sr-only md:mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            Добро пожаловать, {{ Auth::user()->full_name ?: Auth::user()->username }}! 👋
        </h1>
        <p class="text-gray-600 mt-2">
            Вот сводка твоих финансов на {{ now()->format('d.m.Y') }}.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border-l-4 border-emerald-500 bg-green-50 p-4 text-emerald-700 md:mb-6" role="status">
            {{ session('success') }}
        </div>
    @endif

    <section class="balance-overview relative grid grid-cols-2 text-white md:mb-8 md:grid-cols-3 md:gap-6"
             aria-label="Финансовая сводка" x-data="{ amountsHidden: false }">
        <svg class="pointer-events-none absolute inset-0 size-full md:hidden" viewBox="0 0 360 200"
             preserveAspectRatio="none" fill="none" aria-hidden="true">
            <defs>
                <linearGradient id="wave" x1="0" x2="1">
                    <stop stop-color="#fff" stop-opacity="0"/>
                    <stop offset="1" stop-color="#c8fcff" stop-opacity=".5"/>
                </linearGradient>
            </defs>
            <g stroke="url(#wave)" stroke-width=".8">
                @for($i = 0; $i < 24; $i++)
                    <path d="M140 {{ 156 - $i * 3 }} C260 {{ 180 - $i * 6 }} 275 {{ -112 + $i * 10 }} 390 {{ -38 + $i * 6 }}"/>
                @endfor
            </g>
        </svg>

        <div class="relative col-span-2 md:col-span-1 md:rounded-2xl md:bg-gradient-to-br md:from-blue-500 md:to-blue-600 md:p-6 md:shadow-lg">
            <div class="flex items-center justify-between md:mb-4">
                <div class="flex items-center">
                    <h2 class="text-sm font-medium text-blue-100">Общий баланс</h2>
                    <button type="button" class="flex size-11 items-center justify-center rounded-full text-blue-100 active:bg-white/15 md:hidden"
                            @click="amountsHidden = !amountsHidden"
                            :aria-label="amountsHidden ? 'Показать суммы в сводке' : 'Скрыть суммы в сводке'">
                        <svg class="size-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path x-show="amountsHidden" x-cloak d="m3 3 18 18"/>
                        </svg>
                    </button>
                </div>
                <time class="text-xs font-medium text-blue-50 md:hidden" datetime="{{ now()->toDateString() }}">
                    {{ now()->translatedFormat('j F') }}
                </time>
                <svg class="hidden size-8 text-blue-200 md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="balance-total text-3xl font-bold">
                <span :class="{ 'max-md:hidden': amountsHidden }">{{ number_format($totalBalance, 2, ',', ' ') }} ₽</span>
                <span x-show="amountsHidden" x-cloak class="md:hidden">•••••• ₽</span>
            </p>
            <p class="hidden text-sm text-blue-200 mt-2 md:block">По всем кошелькам</p>
        </div>

        @foreach ([
            ['Доходы', $monthlyIncome, $incomeChange, true],
            ['Расходы', $monthlyExpense, $expenseChange, false],
        ] as [$label, $amount, $change, $isIncome])
            @php($positiveChange = $isIncome ? $change >= 0 : $change <= 0)
            <div @class([
                'balance-stat relative min-w-0 md:rounded-2xl md:bg-white md:p-6 md:shadow-sm md:border md:border-gray-100',
                'max-md:pr-2' => $isIncome,
                'max-md:pl-4' => !$isIncome,
            ])>
                <div class="flex items-center gap-1.5 md:mb-4 md:justify-between">
                    <h3 class="text-[13px] font-medium text-blue-50 md:text-sm md:text-gray-500">
                        {{ $label }}<span class="max-md:sr-only"> за месяц</span>
                    </h3>
                    <div @class([
                        'flex size-[21px] items-center justify-center rounded-full max-md:-order-1 md:size-10 md:rounded-lg',
                        'bg-emerald-300/20 text-emerald-200 md:bg-green-100 md:text-green-600' => $isIncome,
                        'bg-orange-200/20 text-orange-200 md:bg-red-100 md:text-red-600' => !$isIncome,
                    ])>
                        <svg class="size-3.5 md:size-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path class="md:hidden" d="{{ $isIncome ? 'M19 5 5 19M5 7v12h12' : 'M5 19 19 5M7 5h12v12' }}"/>
                            <path class="hidden md:block" stroke-width="2" d="{{ $isIncome ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' : 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6' }}"/>
                        </svg>
                    </div>
                </div>
                <p class="balance-value mt-1.5 font-semibold md:mt-0 md:text-3xl md:font-bold md:text-gray-900">
                    <span :class="{ 'max-md:hidden': amountsHidden }"><span class="max-md:sr-only">{{ $isIncome ? '+' : '-' }}</span>{{ number_format($amount, 2, ',', ' ') }} ₽</span>
                    <span x-show="amountsHidden" x-cloak class="md:hidden">••••• ₽</span>
                </p>
                <p class="mt-1 text-[11px] text-blue-100 md:mt-2 md:text-sm {{ $positiveChange ? 'md:text-green-600' : 'md:text-red-600' }}">
                    <span class="font-medium">{{ $change > 0 ? '↑' : ($change < 0 ? '↓' : '') }} {{ str_replace('.', ',', abs($change)) }}%</span>
                    <span class="md:hidden">за месяц</span><span class="hidden md:inline">к прошлому месяцу</span>
                </p>
            </div>
        @endforeach
    </section>

    <section class="mb-6 mt-3 md:mb-8 md:mt-0">
        <h2 class="mb-4 text-xl font-bold text-gray-900 max-md:sr-only">Быстрые действия</h2>
        <div class="dashboard-actions grid grid-cols-3 gap-2 md:gap-4">
            <a href="{{ route('transactions.create', ['type' => 'income']) }}" aria-label="Добавить доход"
               class="hover:border-green-500 hover:bg-green-50">
                <span class="bg-emerald-50 text-emerald-600">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v16m8-8H4"/></svg>
                </span>
                <span class="max-md:hidden">Добавить доход</span><span class="md:hidden">Доход</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'expense']) }}" aria-label="Добавить расход"
               class="hover:border-red-500 hover:bg-red-50">
                <span class="bg-rose-50 text-rose-500">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4"/></svg>
                </span>
                <span class="max-md:hidden">Добавить расход</span><span class="md:hidden">Расход</span>
            </a>
            <a href="{{ route('goals.index') }}" aria-label="Цели накоплений"
               class="hover:border-purple-500 hover:bg-purple-50">
                <span class="bg-violet-50 text-violet-600">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
                <span class="max-md:hidden">Цели накоплений</span><span class="md:hidden">Цели</span>
            </a>
        </div>
    </section>

    <section id="analytics" x-data="dashboardCharts(@js($initialChartData))" class="mb-6 scroll-mt-20 md:mb-8" :aria-busy="loading">
        <div class="relative mb-3 flex flex-wrap items-center justify-between gap-3 md:mb-6">
            <h2 class="text-xl font-bold tracking-tight text-slate-900 md:tracking-normal">
                <span class="hidden md:inline" aria-hidden="true">📊 </span>Аналитика
            </h2>

            <div x-show="loading" x-cloak role="status" class="flex items-center gap-2 text-sm text-blue-600 max-md:absolute max-md:-bottom-2 max-md:w-full max-md:overflow-hidden">
                <span class="h-0.5 w-full animate-pulse bg-indigo-500 md:hidden"></span>
                <span class="hidden size-4 animate-spin rounded-full border-2 border-blue-200 border-t-blue-600 md:block"></span>
                <span class="max-md:sr-only">Загрузка...</span>
            </div>

            <div x-show="chartsAvailable" role="group" aria-label="Период аналитики" class="chart-period">
                <template x-for="opt in periods" :key="opt.value">
                    <button type="button" @click="setPeriod(opt.value)" :aria-pressed="period === opt.value" x-text="opt.label"></button>
                </template>
            </div>
        </div>
        <p x-show="error" x-text="error" x-cloak role="alert" class="mb-4 text-sm text-red-600"></p>

        <div x-show="chartsAvailable" class="charts-grid grid grid-cols-1 gap-3 md:gap-6 lg:grid-cols-2">
            <article class="dashboard-panel">
                <h3 class="mb-3 font-semibold text-slate-900 md:mb-4 md:text-lg md:font-bold">Расходы по категориям</h3>
                <div class="category-chart" :class="{ 'is-empty': !hasCategories }">
                    <div class="category-ring relative">
                        <canvas x-ref="doughnut" role="img" aria-label="Распределение расходов по категориям"></canvas>
                        <div x-show="hasCategories" class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center md:hidden" aria-live="polite">
                            <span class="max-w-[64%] truncate text-[11px] font-medium text-slate-500"
                                  x-text="selectedCategory === null ? 'Всего' : categories.labels[selectedCategory]"></span>
                            <span class="ring-amount mt-0.5 text-center font-bold tracking-tight text-slate-900"
                                  x-text="formatMoney(selectedCategory === null ? categoryTotal : categories.data[selectedCategory])"></span>
                        </div>
                    </div>
                    <div x-show="!hasCategories" x-cloak class="flex items-center justify-center text-sm text-slate-500 md:absolute md:inset-0">
                        Нет расходов за период
                    </div>
                    <div x-show="hasCategories" class="min-w-0 md:hidden">
                        <template x-for="(label, index) in categories.labels.slice(0, expanded ? categories.labels.length : 5)" :key="index">
                            <button type="button" class="category-row" @click="selectCategory(index)" :aria-pressed="selectedCategory === index"
                                    :aria-label="label + ', ' + formatMoney(categories.data[index])">
                                <span class="size-2.5 shrink-0 rounded-full" :style="{ backgroundColor: categories.colors[index] }"></span>
                                <span class="min-w-0 flex-1 text-left" :class="selectedCategory === index ? 'break-words' : 'truncate'" x-text="label"></span>
                                <span class="font-semibold tabular-nums" x-text="categoryShare(index)"></span>
                            </button>
                        </template>
                    </div>
                </div>
                <button type="button" x-show="categories.labels.length > 5" x-cloak class="mt-2 min-h-10 w-full text-sm font-semibold text-indigo-600 md:hidden"
                        @click="expanded = !expanded; selectedCategory = null" :aria-expanded="expanded"
                        x-text="expanded ? 'Свернуть' : 'Все категории (' + categories.labels.length + ')'"></button>
            </article>

            <article class="dashboard-panel">
                <h3 class="mb-3 font-semibold text-slate-900 md:mb-4 md:text-lg md:font-bold">
                    Доходы и расходы<span x-show="period === 'month'" x-cloak class="max-md:text-[13px] max-md:font-normal max-md:text-slate-500"> за 6 месяцев</span>
                </h3>
                <div class="relative h-[218px] md:h-[300px]">
                    <canvas x-ref="bar" role="img" aria-label="Динамика доходов и расходов"></canvas>
                </div>
            </article>
        </div>
    </section>

    <section class="overflow-hidden rounded-[22px] border border-slate-100 bg-white shadow-sm md:rounded-2xl">
        <div class="flex items-center justify-between gap-2 border-b border-gray-100 px-4 py-2 md:px-6 md:py-4">
            <h2 class="font-bold text-gray-900 md:text-xl">
                <span class="md:hidden">Последние операции</span><span class="hidden md:inline">Последние транзакции</span>
            </h2>
            <a href="{{ route('transactions.index') }}" class="flex min-h-11 shrink-0 items-center text-sm font-medium text-blue-600 hover:underline md:min-h-0 md:font-normal">
                <span class="hidden md:inline">Смотреть все →</span>
                <span class="md:hidden">Все →</span>
            </a>
        </div>

        @if($recentTransactions->isEmpty())
            <div class="p-6 text-center md:p-12">
                <p class="text-gray-500 mb-4 md:text-lg">Транзакций пока нет</p>
                <a href="{{ route('transactions.create') }}" class="inline-block rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3 text-sm text-white shadow-md hover:opacity-90 md:px-6 md:text-base">
                    Добавить первую транзакцию →
                </a>
            </div>
        @else
            <x-transaction-table :transactions="$recentTransactions" />
        @endif
    </section>

    @push('scripts')
    <script>
        function dashboardCharts(initial) {
            // Chart.js хранит состояние по ссылкам на объекты. Alpine не должен оборачивать их в Proxy.
            let doughnut, bar, pendingRequest;
            const mobile = window.matchMedia('(max-width: 767px)');
            const money = new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 2 });
            const percent = new Intl.NumberFormat('ru-RU', { style: 'percent', maximumFractionDigits: 1 });
            const months = {
                Jan: 'Янв', Feb: 'Фев', Mar: 'Мар', Apr: 'Апр', May: 'Май', Jun: 'Июн',
                Jul: 'Июл', Aug: 'Авг', Sep: 'Сен', Oct: 'Окт', Nov: 'Ноя', Dec: 'Дек',
            };

            function adaptCharts() {
                doughnut.options.plugins.legend.display = !mobile.matches;
                doughnut.options.cutout = mobile.matches ? '72%' : '50%';
                doughnut.options.plugins.tooltip.enabled = !mobile.matches;
                doughnut.update('none');
                bar.update('none');
            }

            return {
                period: 'month',
                loading: false,
                error: '',
                chartsAvailable: typeof Chart !== 'undefined',
                categories: initial.expenseCategories,
                selectedCategory: null,
                expanded: false,

                periods: [
                    { value: 'week',  label: 'Неделя' },
                    { value: 'month', label: 'Месяц' },
                    { value: 'year',  label: 'Год' },
                ],

                get hasCategories() {
                    return this.categories.data.length > 0;
                },

                get categoryTotal() {
                    return this.categories.data.reduce((total, amount) => total + amount, 0);
                },

                formatMoney(amount) {
                    return money.format(amount) + ' ₽';
                },

                categoryShare(index) {
                    const share = this.categoryTotal ? this.categories.data[index] / this.categoryTotal : 0;
                    return share > 0 && share < 0.001 ? '<0,1%' : percent.format(share);
                },

                selectCategory(index) {
                    this.selectedCategory = this.selectedCategory === index ? null : index;
                },

                init() {
                    if (!this.chartsAvailable) {
                        this.error = 'Не удалось загрузить графики. Обновите страницу.';
                        return;
                    }

                    this.$nextTick(() => {
                        this.createCharts(initial);
                        mobile.addEventListener('change', adaptCharts);
                    });
                },

                destroy() {
                    pendingRequest?.abort();
                    mobile.removeEventListener('change', adaptCharts);
                    doughnut?.destroy();
                    bar?.destroy();
                },

                async setPeriod(period) {
                    pendingRequest?.abort();
                    this.error = '';
                    if (this.period === period) {
                        pendingRequest = null;
                        this.loading = false;
                        return;
                    }

                    pendingRequest = new AbortController();
                    const { signal } = pendingRequest;
                    this.loading = true;
                    try {
                        const response = await fetch(`{{ route('dashboard.charts') }}?period=${period}`, {
                            headers: { Accept: 'application/json' },
                            signal,
                        });
                        if (!response.ok) {
                            throw new Error('HTTP ' + response.status);
                        }

                        const data = await response.json();
                        if (!signal.aborted) {
                            this.updateCharts(data);
                            this.period = period;
                            this.selectedCategory = null;
                            this.expanded = false;
                            this.categories = data.expenseCategories;
                        }
                    } catch (error) {
                        if (!signal.aborted) {
                            console.error('Ошибка загрузки графиков', error);
                            this.error = 'Не удалось обновить графики. Попробуйте ещё раз.';
                        }
                    } finally {
                        if (!signal.aborted) {
                            this.loading = false;
                            pendingRequest = null;
                        }
                    }
                },

                updateCharts({ expenseCategories, monthlyStats }) {
                    // В новом периоде под тем же индексом может оказаться другая категория.
                    doughnut.data.labels.forEach((_, index) => {
                        if (!doughnut.getDataVisibility(index)) {
                            doughnut.toggleDataVisibility(index);
                        }
                    });
                    doughnut.data.labels = expenseCategories.labels;
                    doughnut.data.datasets[0].data = expenseCategories.data;
                    doughnut.data.datasets[0].backgroundColor = expenseCategories.colors;
                    doughnut.update();

                    bar.data.labels = monthlyStats.labels;
                    bar.data.datasets[0].data = monthlyStats.income;
                    bar.data.datasets[1].data = monthlyStats.expense;
                    bar.update();
                },

                createCharts({ expenseCategories, monthlyStats }) {
                    doughnut = new Chart(this.$refs.doughnut, {
                        type: 'doughnut',
                        data: {
                            labels: expenseCategories.labels,
                            datasets: [{
                                data: expenseCategories.data,
                                backgroundColor: expenseCategories.colors,
                                borderWidth: 2,
                                borderColor: '#ffffff',
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: mobile.matches ? '72%' : '50%',
                            onClick: (_, elements) => {
                                if (mobile.matches) {
                                    this.selectCategory(elements[0]?.index ?? null);
                                }
                            },
                            plugins: {
                                legend: {
                                    display: !mobile.matches,
                                    position: 'bottom',
                                    labels: { padding: 15, usePointStyle: true, pointStyle: 'circle' }
                                },
                                tooltip: {
                                    enabled: !mobile.matches,
                                    callbacks: {
                                        label: (ctx) => {
                                            const v = ctx.parsed || 0;
                                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                            const pct = total ? ((v / total) * 100).toFixed(1) : 0;
                                            return `${ctx.label}: ${v.toLocaleString('ru-RU')} ₽ (${pct}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });

                    bar = new Chart(this.$refs.bar, {
                        type: 'bar',
                        data: {
                            labels: monthlyStats.labels,
                            datasets: [
                                {
                                    label: 'Доходы',
                                    data: monthlyStats.income,
                                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                                    borderRadius: 6,
                                },
                                {
                                    label: 'Расходы',
                                    data: monthlyStats.expense,
                                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                                    borderRadius: 6,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, boxHeight: 8, padding: 16 }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => `${ctx.dataset.label}: ${(ctx.parsed.y || 0).toLocaleString('ru-RU')} ₽`
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: { display: false },
                                    ticks: {
                                        maxRotation: 0,
                                        callback(value) {
                                            const label = this.getLabelForValue(value);
                                            return mobile.matches ? months[label.split(' ')[0]] ?? label : label;
                                        }
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    border: { display: false },
                                    grid: { color: '#eef1f6' },
                                    ticks: {
                                        maxTicksLimit: 6,
                                        callback: (v) => mobile.matches && v >= 1000
                                            ? money.format(v / 1000) + ' тыс.'
                                            : money.format(v) + ' ₽'
                                    }
                                }
                            }
                        }
                    });
                }
            }
        }
    </script>
    @endpush

</x-layout>
