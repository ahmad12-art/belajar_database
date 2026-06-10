<!DOCTYPE html>
<html>
<head>
    <title>CRUD Laravel</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl p-10 w-full max-w-4xl">

        <h1 class="text-4xl font-bold text-center mb-3">
            CRUD Mahasiswa
        </h1>

        <p class="text-center text-gray-500 mb-10">
            Perbandingan Query Builder dan Raw SQL
        </p>

        <div class="grid md:grid-cols-2 gap-8">

            <a href="/qb"
               class="bg-blue-500 hover:bg-blue-600 text-white p-10 rounded-xl text-center shadow-lg">

                <h2 class="text-2xl font-bold mb-2">
                    Query Builder
                </h2>

                <p>
                    CRUD menggunakan DB::table()
                </p>

            </a>

            <a href="/raw"
               class="bg-green-500 hover:bg-green-600 text-white p-10 rounded-xl text-center shadow-lg">

                <h2 class="text-2xl font-bold mb-2">
                    Raw SQL
                </h2>

                <p>
                    CRUD menggunakan SQL Murni
                </p>

            </a>

        </div>

    </div>

</div>

</body>
</html>