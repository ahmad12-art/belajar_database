<!DOCTYPE html>
<html>
<head>
    <title>Query Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">

<div class="max-w-6xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">
        Query Builder
    </h1>

    <form action="/qb" method="POST"
          class="bg-white p-6 rounded-xl shadow mb-6">

        @csrf

        <div class="grid md:grid-cols-4 gap-4">

            <input type="text" name="nama"
                placeholder="Nama"
                class="border p-3 rounded">

            <input type="text" name="nim"
                placeholder="NIM"
                class="border p-3 rounded">

            <input type="text" name="prodi"
                placeholder="Prodi"
                class="border p-3 rounded">

            <input type="number" name="semester"
                placeholder="Semester"
                class="border p-3 rounded">

        </div>

        <button
            class="mt-4 bg-blue-500 text-white px-5 py-2 rounded">
            Simpan
        </button>

    </form>

    <table class="w-full bg-white shadow rounded-xl">

        <thead>

        <tr class="bg-slate-800 text-white">

            <th class="p-3">Nama</th>
            <th class="p-3">NIM</th>
            <th class="p-3">Prodi</th>
            <th class="p-3">Semester</th>

        </tr>

        </thead>

        <tbody>

        @foreach($mahasiswa as $m)

        <tr class="border-b">

            <td class="p-3">{{ $m->nama }}</td>
            <td class="p-3">{{ $m->nim }}</td>
            <td class="p-3">{{ $m->prodi }}</td>
            <td class="p-3">{{ $m->semester }}</td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

</body>
</html>