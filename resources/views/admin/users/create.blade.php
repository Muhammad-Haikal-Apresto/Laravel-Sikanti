@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('title-page', 'Tambah Pengguna')
@section('content')
@include('components.navigation_user')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Tambah Pengguna</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- NIP -->
        <div>
            <label for="nip" class="block font-semibold text-sm mb-2">NIP <span class="text-red-500">*</span></label>
            <input type="text" name="nip" placeholder="Input NIP pengguna" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            @error('nip')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nama -->
        <div>
            <label for="name" class="block font-semibold text-sm mb-2">Nama <span class="text-red-500">*</span></label>
            <input type="text" name="name" placeholder="Input nama pengguna" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block font-semibold text-sm mb-2">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" placeholder="Input email pengguna" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Role -->
        <div>
            <label for="role" class="block font-semibold text-sm mb-2">Role Pengguna <span class="text-red-500">*</span></label>
            <select name="role" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
                <option value="">-- Pilih Role Pengguna --</option>
                <option value="Admin">Admin</option>
                <option value="Arsiparis">Arsiparis</option>
                <option value="Pegawai">Pegawai</option>
                <option value="Kepala Balai">Kepala Balai</option>
                <option value="Pejabat Pembuat Komitmen">Pejabat Pembuat Komitmen</option>
                <option value="Satuan Pengawas Internal">Satuan Pengawas Internal</option>
                <option value="Pejabat Pelaporan">Pejabat Pelaporan</option>
            </select>
            @error('role')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block font-semibold text-sm mb-2">Kata Sandi <span class="text-red-500">*</span></label>
            <input type="password" name="password" placeholder="Input kata sandi" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div>
            <label for="password_confirmation" class="block font-semibold text-sm mb-2">Konfirmasi Kata Sandi <span class="text-red-500">*</span></label>
            <input type="password" name="password_confirmation" placeholder="Konfirmasi kata sandi" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            @error('password_confirmation')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('users.index') }}"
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
