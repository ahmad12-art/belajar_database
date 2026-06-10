@extends('layouts.app')

@section('title','Tambah Mahasiswa')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow">

    <h1 class="text-2xl font-bold mb-6">
        Tambah Mahasiswa (Query Builder)
    </h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-600 p-4 rounded mb-4">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>
    @endif

    <form action="{{ route('qb.store') }}"
          method="POST">

        @csrf

        <div class="mb-4">

            <label class="block mb-2">
                Nama
            </label>

            <input type="text"
                   name="nama"
                   value="{{ old('nama') }}"
                   class="w-full border p-3 rounded-lg">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                NIM
            </label>

            <input type="text"
                   name="nim"
                   value="{{ old('nim') }}"
                   class="w-full border p-3 rounded-lg">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Prodi
            </label>

            <input type="text"
                   name="prodi"
                   value="{{ old('prodi') }}"
                   class="w-full border p-3 rounded-lg">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Semester
            </label>

            <input type="number"
                   name="semester"
                   value="{{ old('semester') }}"
                   class="w-full border p-3 rounded-lg">

        </div>

        <div class="flex gap-3">

            <button
                class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-3 rounded-lg">

                Simpan

            </button>

            <a href="{{ route('qb.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection