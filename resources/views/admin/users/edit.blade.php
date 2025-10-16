@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('title-page', 'Edit Pengguna')
@section('content')
@include('components.navigation_user')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Edit Pengguna</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- NIP -->
        <div class="space-y-1">
            <label for="nip" class="block font-semibold text-sm mb-2">NIP <span class="text-red-500">*</span></label>
            <input type="text" id="nip" name="nip" value="{{ $user->nip }}" readonly class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] cursor-not-allowed shadow-inner" required>
        </div>

        <!-- Nama -->
        <div class="space-y-1">
            <label for="name" class="block font-semibold text-sm mb-2">Nama <span class="text-red-500">*</span></label>
            <input type="text" id="name" name="name" value="{{ $user->name }}" readonly class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] cursor-not-allowed shadow-inner" required>
        </div>

        <!-- Email -->
        <div class="space-y-1">
            <label for="email" class="block font-semibold text-sm mb-2">Email <span class="text-red-500">*</span></label>
            <input type="email" id="email" name="email" value="{{ $user->email }}" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <!-- Role -->
        <div class="space-y-1">
            <label for="role" class="block font-semibold text-sm mb-2">Role Pengguna <span class="text-red-500">*</span></label>
            <select name="role" id="role" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
                <option value="">-- Pilih Role Pengguna --</option>
                @foreach ($roles as $role)
                    <option value="{{ $role }}" {{ $user->role === $role ? 'selected' : '' }}>
                        {{ ucfirst($role) }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="space-y-1">
            <label for="password" class="block font-semibold text-sm mb-2">Kata Sandi Baru (Opsional)</label>
            <input type="password" name="password" id="password" placeholder="Input kata sandi baru" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]">
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div class="space-y-1">
            <label for="password_confirmation" class="block font-semibold text-sm mb-2">Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi kata sandi baru" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]">
        </div>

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
