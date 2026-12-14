<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wydatki') – {{__('Menedżer wydatków')}}</title>
    <script>
    document.documentElement.dataset.theme = localStorage.getItem('theme') || 'light';
    </script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('dashboard') }}">{{__('Menedżer wydatków')}}</a>
    <button type="button" class="nav-toggle" id="navToggle"
            aria-controls="mainNav" aria-expanded="false">☰ {{ __('Menu') }}</button>
    <nav id="mainNav">
        <a href="{{ route('locale', 'pl') }}">PL</a> |
        <a href="{{ route('locale', 'en') }}">EN</a>
        <select id="themeSelect" aria-label="{{ __('Motyw') }}">
            <option value="light">{{__('Jasny')}}</option>
            <option value="dark">{{__('Ciemny')}}</option>
            <option value="contrast">{{__('Wysoki kontrast')}}</option>
        </select>
        @auth
            <a href="{{ route('history.index') }}">{{ __('Historia') }}</a>
            <a href="{{ route('subscriptions.index') }}">{{__('Subskrypcje')}}</a>
            <a href="{{ route('expenses.index') }}">{{__('Wydatki')}}</a>
            <a href="{{ route('categories.index') }}">{{__('Kategorie')}}</a>
            <span>{{ auth()->user()->name }}</span>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">{{__('Wyloguj')}}</button>
            </form>
        @endauth
    </nav>
</header>
<main class="container">
    @yield('content')
</main>
<footer class="footer">&copy; {{ date('Y') }} {{__('Menedżer wydatków')}}</footer>
<script>
    const select = document.getElementById('themeSelect');
    if (select) {
        select.value = document.documentElement.dataset.theme;
        select.addEventListener('change', () => {
            document.documentElement.dataset.theme = select.value;
            localStorage.setItem('theme', select.value);
        });
    }
    const toggle = document.getElementById('navToggle');
    const nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }
</script>
</body>
</html>