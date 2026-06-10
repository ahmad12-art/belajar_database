@extends('layouts.app')

@section('title','Edit Mahasiswa')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow">

    <h1 class="text-2xl font-bold mb-6">
        Edit Mahasiswa
    </h1>

    <form action="{{ route('raw.update',$mahasiswa->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Nama</label>
            <input type="text"
                   name="nama"
                   value="{{ $mahasiswa->nama }}"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-4">
            <label>NIM</label>
            <input type="text"
                   name="nim"
                   value="{{ $mahasiswa->nim }}"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-4">
            <label>Prodi</label>
            <input type="text"
                   name="prodi"
                   value="{{ $mahasiswa->prodi }}"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-4">
            <label>Semester</label>
            <input type="number"
                   name="semester"
                   value="{{ $mahasiswa->semester }}"
                   class="w-full border p-3 rounded-lg">
        </div>

        <button
            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow-md transition">
            Update
        </button>

    </form>

</div>

@endsection