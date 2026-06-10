@extends('layouts.app')

@section('title','Tambah Mahasiswa')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow">

    <h1 class="text-2xl font-bold mb-6">
        Tambah Mahasiswa
    </h1>

    <form action="{{ route('raw.store') }}"
          method="POST">

        @csrf

        <div class="mb-4">
            <label>Nama</label>
            <input type="text"
                   name="nama"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-4">
            <label>NIM</label>
            <input type="text"
                   name="nim"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-4">
            <label>Prodi</label>
            <input type="text"
                   name="prodi"
                   class="w-full border p-3 rounded-lg">
        </div>

        <div class="mb-4">
            <label>Semester</label>
            <input type="number"
                   name="semester"
                   class="w-full border p-3 rounded-lg">
        </div>

        <button
            class="bg-blue-500 text-white px-5 py-3 rounded-lg">
            Simpan
        </button>

    </form>

</div>

@endsection