<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>

<body class="bg-slate-100 dark:bg-slate-900 transition duration-300">

<!-- NAVBAR -->
<nav class="bg-white dark:bg-slate-800 shadow-lg sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-16">

            <!-- LOGO -->
            <div class="flex items-center gap-3">

                <div class="bg-blue-600 p-2 rounded-lg">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0112 20.055a12.083 12.083 0 01-6.16-9.477L12 14z"/>

                    </svg>

                </div>

                <div>

                    <h1 class="font-bold text-slate-800 dark:text-white">
                        Sistem Mahasiswa
                    </h1>

                    <p class="text-xs text-gray-500">
                        Laravel 12 CRUD
                    </p>

                </div>

            </div>

            <!-- MENU -->
            <div class="flex items-center gap-6">

                <a href="/"
                   class="text-gray-600 hover:text-blue-600 dark:text-gray-300">
                    Dashboard
                </a>

                <a href="/raw"
                   class="text-gray-600 hover:text-green-600 dark:text-gray-300">
                    Raw SQL
                </a>

                <a href="/qb"
                   class="text-gray-600 hover:text-blue-600 dark:text-gray-300">
                    Query Builder
                </a>

                <!-- DARK MODE -->
                <button onclick="document.documentElement.classList.toggle('dark')"
                        class="bg-slate-200 dark:bg-slate-700 px-3 py-2 rounded-lg">

                    🌙

                </button>

            </div>

        </div>

    </div>

</nav>

<div class="max-w-7xl mx-auto p-6">

    @yield('content')

</div>

</body>
</html>