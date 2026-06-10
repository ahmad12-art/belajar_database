@extends('layouts.app')

@section('title','Data Mahasiswa Query Builder')

@section('content')

<!-- STATISTIC CARDS -->

<div class="grid md:grid-cols-3 gap-6 mb-8">

    <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white p-6 rounded-2xl shadow-lg">

        <p class="text-sm opacity-80">
            Total Mahasiswa
        </p>

        <h2 class="text-4xl font-bold mt-2">
            {{ count($mahasiswa) }}
        </h2>

    </div>

    <div class="bg-gradient-to-r from-green-500 to-green-700 text-white p-6 rounded-2xl shadow-lg">

        <p class="text-sm opacity-80">
            Database
        </p>

        <h2 class="text-2xl font-bold mt-2">
            MySQL
        </h2>

    </div>

    <div class="bg-gradient-to-r from-purple-500 to-purple-700 text-white p-6 rounded-2xl shadow-lg">

        <p class="text-sm opacity-80">
            Framework
        </p>

        <h2 class="text-2xl font-bold mt-2">
            Laravel 12
        </h2>

    </div>

</div>

<div class="bg-white rounded-2xl shadow-lg p-6">
    

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold">
                Data Mahasiswa
            </h1>

            <p class="text-gray-500">
                CRUD Menggunakan Query Builder
            </p>
        </div>

        <a href="{{ route('qb.create') }}"
           class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-3 rounded-lg">

            + Tambah Mahasiswa

        </a>

    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full overflow-hidden rounded-xl">

    <thead>

        <tr class="bg-slate-800 text-white">

            <th class="p-4">No</th>
            <th class="p-4">Nama</th>
            <th class="p-4">NIM</th>
            <th class="p-4">Prodi</th>
            <th class="p-4">Semester</th>
            <th class="p-4">Status</th>
            <th class="p-4">Aksi</th>

        </tr>

    </thead>

    <tbody>

        @forelse($mahasiswa as $m)

        <tr class="odd:bg-white even:bg-slate-50 hover:bg-blue-50 transition">

            <td class="p-4">{{ $loop->iteration }}</td>

            <td class="p-4 font-medium">
                {{ $m->nama }}
            </td>

            <td class="p-4">
                {{ $m->nim }}
            </td>

            <td class="p-4">
                {{ $m->prodi }}
            </td>

            <td class="p-4">
                {{ $m->semester }}
            </td>

            <td class="p-4">

                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                    Aktif

                </span>

            </td>

            <td class="p-4">

                    <div class="flex gap-2">

                        <a href="{{ route('qb.edit',$m->id) }}"
                           class="bg-yellow-500 text-white px-3 py-2 rounded">

                            Edit

                        </a>

                        <form action="{{ route('qb.destroy',$m->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Apakah Anda Yakin Ingin menghapus Data?')"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow-md transition">

                                Hapus

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6"
                    class="text-center p-5 text-gray-500">

                    Belum ada data mahasiswa

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection