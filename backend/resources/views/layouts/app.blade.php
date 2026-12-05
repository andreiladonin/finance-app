<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'FinanceApp')</title>
    
    <!-- Стили -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Дополнительные стили для конкретной страницы -->
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50">
    
    <!-- Шапка (подключаем компонент) -->
    <x-header :balance="$balance ?? 0" :notificationsCount="$notificationsCount ?? 0" />

    <!-- Основной контент -->
    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="bg-white border-t border-gray-200 mt-8">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
            © 2026 FinanceApp. Все права защищены.
        </div>
    </footer>

    <!-- Скрипты для конкретных страниц -->
    @stack('scripts')
</body>
</html>