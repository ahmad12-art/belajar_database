@extends('layouts.app')

@section('title','Edit Mahasiswa')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow">

    <h1 class="text-2xl font-bold mb-6">
        Edit Mahasiswa (Query Builder)
    </h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-600 p-4 rounded mb-4">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>
    @endif

    <form action="{{ route('qb.update',$mahasiswa->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block mb-2">
                Nama
            </label>

            <input type="text"
                   name="nama"
                   value="{{ $mahasiswa->nama }}"
                   class="w-full border p-3 rounded-lg">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                NIM
            </label>

            <input type="text"
                   name="nim"
                   value="{{ $mahasiswa->nim }}"
                   class="w-full border p-3 rounded-lg">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Prodi
            </label>

            <input type="text"
                   name="prodi"
                   value="{{ $mahasiswa->prodi }}"
                   class="w-full border p-3 rounded-lg">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Semester
            </label>

            <input type="number"
                   name="semester"
                   value="{{ $mahasiswa->semester }}"
                   class="w-full border p-3 rounded-lg">

        </div>

        <div class="flex gap-3">

            <button
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow-md transition">

                Update

            </button>

            <a href="{{ route('qb.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection