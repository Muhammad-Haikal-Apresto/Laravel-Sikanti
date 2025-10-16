@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('title-page', 'Tambah Kategori')
@section('content')
@include('components.navigation_kt')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Tambah Kategori</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Nama Kategori/Subkategori -->
        <div>
            <label for="nama_kategori" class="block font-semibold text-sm mb-2">Nama Kategori / Subkategori <span class="text-red-500">*</span></label>
            <input type="text" id="nama_kategori" name="nama_kategori" placeholder="Masukkan nama kategori atau subkategori" value="{{ old('nama_kategori') }}" required autocomplete="off"
                class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('nama_kategori') @enderror">
            @error('nama_kategori')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Induk Kategori -->
        <div>
            <label for="parent_id" class="block font-semibold text-sm mb-2">Kategori Utama (pilih jika diatas subkategori)</label>
            <select id="parent_id" name="parent_id" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]">
                <option value="">-- Kategori Utama --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('parent_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex justify-end gap-4 mt-4">
            <a href="{{ route('categories.index') }}" 
            class="group flex items-center gap-2 text-sm px-5 py-2 border  border-[#0F6EAC] text-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC]  hover:text-white transition">
                Batal
            </a>
            <button type="submit"
                class="flex items-center gap-2 text-sm px-5 py-2 border-[#0F6EAC] rounded-lg bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
