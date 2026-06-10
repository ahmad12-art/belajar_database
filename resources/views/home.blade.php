<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">

<div class="min-h-screen flex items-center justify-center">

    <div class="max-w-6xl w-full p-8">

        <div class="text-center mb-12">

            <h1 class="text-5xl font-bold text-white mb-4">
                CRUD Mahasiswa
            </h1>

            <p class="text-slate-300">
                Implementasi Raw SQL dan Query Builder Laravel 12
            </p>

        </div>

        <div class="grid md:grid-cols-2 gap-8">

            <!-- RAW SQL -->

            <a href="/raw"
               class="group bg-gradient-to-r from-green-500 to-green-700 rounded-3xl p-10 shadow-2xl hover:scale-105 transition">

                <div class="text-white">

                    <h2 class="text-3xl font-bold mb-3">
                        Raw SQL
                    </h2>

                    <p>
                        Menggunakan SELECT, INSERT,
                        UPDATE dan DELETE secara langsung.
                    </p>

                </div>

            </a>

            <!-- QB -->

            <a href="/qb"
               class="group bg-gradient-to-r from-blue-500 to-blue-700 rounded-3xl p-10 shadow-2xl hover:scale-105 transition">

                <div class="text-white">

                    <h2 class="text-3xl font-bold mb-3">
                        Query Builder
                    </h2>

                    <p>
                        Menggunakan DB::table()
                        dengan sintaks Laravel.
                    </p>

                </div>

            </a>

        </div>

    </div>

</div>

</body>
</html>