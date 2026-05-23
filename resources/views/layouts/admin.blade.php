<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ИдёмВКино')</title>
    <link rel="stylesheet" href="{{ asset('css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900&subset=cyrillic,cyrillic-ext,latin-ext" rel="stylesheet">
    <style>
        .popup {
            display: none;
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: 100;
            top: 0;
            left: 0;
        }
        .popup.active {
            display: block;
            background: rgba(0,0,0,0.7);
        }
        .popup__container {
            position: relative;
            width: 100%;
        }
        .popup__content {
            position: relative;
            top: 100px;
            background-color: rgba(234, 233, 235, 0.95);
            width: 960px;
            margin: 0 auto;
        }
        .popup__header {
            box-sizing: border-box;
            padding: 16px 42px;
            background-color: #63536C;
            color: #FFFFFF;
        }
        .popup__title {
            font-size: 2.2rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .popup__dismiss {
            float: right;
        }
        .popup__dismiss img {
            height: 1em;
            transition: .3s all ease;
        }
        .popup__wrapper {
            padding: 35px 104px;
        }
    </style>
</head>
<body>
    <header class="page-header">
        <h1 class="page-header__title">Идём<span>в</span>кино</h1>
        <span class="page-header__subtitle">Администраторррская</span>
        @auth
            <form action="{{ url('index.php/admin/logout') }}" method="POST" style="display:inline; float:right;">
                @csrf
                <button type="submit" class="conf-step__button conf-step__button-regular">Выйти</button>
            </form>
        @endauth
    </header>

    <main class="conf-steps">
        @yield('content')
    </main>

    <script src="{{ asset('admin/js/accordeon.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>