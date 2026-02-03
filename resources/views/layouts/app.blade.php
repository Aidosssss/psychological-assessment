<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PsyAssess') }} - Система оценки психологической устойчивости</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Живой анимированный фон */
        .animated-bg {
            background: linear-gradient(-45deg, #667eea, #764ba2, #6B8DD6, #8E37D7, #4facfe, #00f2fe);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Плавающие частицы */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite;
        }

        .particle:nth-child(1) {
            left: 10%;
            animation-delay: 0s;
            animation-duration: 20s;
        }

        .particle:nth-child(2) {
            left: 20%;
            animation-delay: 2s;
            animation-duration: 25s;
        }

        .particle:nth-child(3) {
            left: 30%;
            animation-delay: 4s;
            animation-duration: 18s;
        }

        .particle:nth-child(4) {
            left: 40%;
            animation-delay: 1s;
            animation-duration: 22s;
        }

        .particle:nth-child(5) {
            left: 50%;
            animation-delay: 3s;
            animation-duration: 28s;
        }

        .particle:nth-child(6) {
            left: 60%;
            animation-delay: 5s;
            animation-duration: 24s;
        }

        .particle:nth-child(7) {
            left: 70%;
            animation-delay: 2s;
            animation-duration: 19s;
        }

        .particle:nth-child(8) {
            left: 80%;
            animation-delay: 4s;
            animation-duration: 21s;
        }

        .particle:nth-child(9) {
            left: 90%;
            animation-delay: 1s;
            animation-duration: 26s;
        }

        .particle:nth-child(10) {
            left: 15%;
            animation-delay: 3s;
            animation-duration: 23s;
        }

        .particle:nth-child(11) {
            left: 25%;
            animation-delay: 0s;
            animation-duration: 27s;
        }

        .particle:nth-child(12) {
            left: 35%;
            animation-delay: 2s;
            animation-duration: 20s;
        }

        .particle:nth-child(13) {
            left: 45%;
            animation-delay: 4s;
            animation-duration: 24s;
        }

        .particle:nth-child(14) {
            left: 55%;
            animation-delay: 1s;
            animation-duration: 22s;
        }

        .particle:nth-child(15) {
            left: 65%;
            animation-delay: 3s;
            animation-duration: 19s;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg) scale(0);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-100vh) rotate(720deg) scale(1);
                opacity: 0;
            }
        }

        /* Волновой эффект */
        .wave {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            z-index: -1;
            opacity: 0.3;
        }

        .wave svg {
            position: absolute;
            bottom: 0;
            width: 200%;
            height: 100%;
        }

        .wave svg:nth-child(1) {
            animation: wave 30s linear infinite;
            fill: rgba(255, 255, 255, 0.3);
        }

        .wave svg:nth-child(2) {
            animation: wave 15s linear reverse infinite;
            fill: rgba(255, 255, 255, 0.2);
            opacity: 0.5;
        }

        @keyframes wave {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* Стеклянный эффект для карточек */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="font-sans antialiased">
    <!-- Живой фон -->
    <div class="animated-bg"></div>

    <!-- Плавающие частицы -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- Волны снизу -->
    <div class="wave">
        <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
            <path d="M0,50 C150,100 350,0 500,50 C650,100 850,0 1000,50 C1150,100 1350,0 1440,50 L1440,100 L0,100 Z">
            </path>
        </svg>
        <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
            <path d="M0,50 C150,0 350,100 500,50 C650,0 850,100 1000,50 C1150,0 1350,100 1440,50 L1440,100 L0,100 Z">
            </path>
        </svg>
    </div>

    <div class="min-h-screen">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white/90 backdrop-blur-md shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-green-100/90 backdrop-blur-md border border-green-400 text-green-700 px-4 py-3 rounded relative"
                    role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-red-100/90 backdrop-blur-md border border-red-400 text-red-700 px-4 py-3 rounded relative"
                    role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    @stack('scripts')

    <script>
        // Простая система переводов
        let currentLanguage = localStorage.getItem('lang') || 'ru';

        const dict = {
            ru: { dashboard: 'Панель управления', personnel: 'Военнослужащие', tests: 'Тесты', assessments: 'Оценки', faceAnalysis: 'Анализ лица', statistics: 'Статистика', logout: 'Выход', profile: 'Профиль', users: 'Пользователи', totalTests: 'Всего тестов', active: 'Активных', questions: 'Вопросов', assessments_count: 'Проведено оценок', search: 'Поиск по названию или коду', status: 'Статус', filtersSearch: 'Фильтры и поиск', searchByNameCode: 'Поиск по названию или коду' },
            kk: { dashboard: 'Басқару тақтасы', personnel: 'Әскери қызметшілер', tests: 'Тестілер', assessments: 'Бағалаулар', faceAnalysis: 'Жүз анализі', statistics: 'Статистика', logout: 'Шығу', profile: 'Профиль', users: 'Пользователи', totalTests: 'Барлық тестілер', active: 'Іске қосулы', questions: 'Сұрақтар', assessments_count: 'Жүргізілген бағалаулар', search: 'Аты немесе коды бойынша іздеу', status: 'Күйі', filtersSearch: 'Сүзгілер және іздеу', searchByNameCode: 'Аты немесе коды бойынша іздеу' },
            en: { dashboard: 'Dashboard', personnel: 'Military Personnel', tests: 'Tests', assessments: 'Assessments', faceAnalysis: 'Face Analysis', statistics: 'Statistics', logout: 'Logout', profile: 'Profile', users: 'Users', totalTests: 'Total Tests', active: 'Active', questions: 'Questions', assessments_count: 'Assessments Conducted', search: 'Search by name or code', status: 'Status', filtersSearch: 'Filters and Search', searchByNameCode: 'Search by name or code' }
        };

        function t(key) {
            return dict[currentLanguage]?.[key] || key;
        }

        function setLanguage(lang) {
            currentLanguage = lang;
            localStorage.setItem('lang', lang);

            // Обновить все текст
            document.querySelectorAll('[data-key]').forEach(el => {
                el.textContent = t(el.getAttribute('data-key'));
            });

            // Обновить кнопки
            document.querySelectorAll('.lang-btn').forEach(btn => {
                btn.classList.toggle('bg-blue-600', btn.dataset.lang === lang);
                btn.classList.toggle('bg-gray-400', btn.dataset.lang !== lang);
            });
        }

        // Инит при загрузке
        window.addEventListener('load', () => {
            document.querySelectorAll('[data-key]').forEach(el => {
                el.textContent = t(el.getAttribute('data-key'));
            });

            document.querySelectorAll('.lang-btn').forEach(btn => {
                btn.classList.toggle('bg-blue-600', btn.dataset.lang === currentLanguage);
                btn.classList.toggle('bg-gray-400', btn.dataset.lang !== currentLanguage);
            });
        });
    </script>
</body>

</html>