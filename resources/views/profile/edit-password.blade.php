@extends('layouts.app')
@section('title', 'Ganti Kata Sandi')
@section('title-page', 'Ganti Kata Sandi')
@section('content')
@include('components.navigation_profile')

<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Edit Kata Sandi</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <form id="formProfile" action="{{ route('profile.password.update') }}" onsubmit="return confirmSubmit(event)" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Password Lama --}}
        <div>
            <label class="block font-semibold text-sm mb-2">Kata Sandi Lama <span class="text-red-500">*</span></label>
            <input type="password" name="current_password" placeholder="Masukkan kata sandi lama" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            @error('current_password')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password Baru --}}
        <div>
            <label class="block font-semibold text-sm mb-2">Kata Sandi Baru <span class="text-red-500">*</span></label>
            <input type="password" name="new_password" placeholder="Masukkan kata sandi baru" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            @error('new_password')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Konfirmasi Password Baru --}}
        <div>
            <label class="block font-semibold text-sm mb-2">Konfirmasi Kata Sandi Baru <span class="text-red-500">*</span></label>
            <input type="password" name="new_password_confirmation" placeholder="Konfirmasi kata sandi baru" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('profile.show') }}"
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
{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmSubmit(event) {
        event.preventDefault();
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data akan diperbarui!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal',
            reverseButtons: true, // Ini supaya tombol batal di kiri, simpan di kanan
            buttonsStyling: false, // Supaya kita bisa styling tombol manual
            customClass: {
                confirmButton: 'btn-confirm',
                cancelButton: 'btn-cancel'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formProfile').submit();
            }
        });
        return false;
    }
</script>

<style>
    /* Styling tombol Batal (mirip class tailwind: border border-blue-600 text-blue-600 rounded-lg px-5 py-2 text-sm) */
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem; /* gap-2 */
        font-size: 0.875rem; /* text-sm */
        padding: 0.5rem 1.25rem; /* py-2 px-5 */
        border: 1px solid #2563EB; /* border-blue-600 */
        color: #2563EB; /* text-blue-600 */
        border-radius: 0.5rem; /* rounded-lg */
        background-color: transparent;
        cursor: pointer;
        transition: background-color 0.2s, color 0.2s;
    }
    .btn-cancel:hover {
        background-color: #2563EB; /* hover:bg-blue-600 */
        color: white; /* hover:text-white */
    }

    /* Styling tombol Simpan (mirip bg-blue-600 text-white rounded-lg px-5 py-2 text-sm) */
    .btn-confirm {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem; /* gap-2 */
        font-size: 0.875rem; /* text-sm */
        padding: 0.5rem 1.25rem; /* py-2 px-5 */
        background-color: #2563EB; /* bg-blue-600 */
        color: white;
        border-radius: 0.5rem; /* rounded-lg */
        border: none;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .btn-confirm:hover {
        background-color: #1D4ED8; /* hover:bg-blue-700 */
    }
</style>
@endsection
