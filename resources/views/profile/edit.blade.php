@extends('layouts.app')
@section('title', 'Edit Profil')
@section('title-page', 'Edit Profil')
@section('content')
@include('components.navigation_profile')


<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Edit Profil</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <form id="formProfile" action="{{ route('profile.update') }}" onsubmit="return confirmSubmit(event)" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- NIP --}}
        <div>
            <label class="block font-semibold text-sm mb-2">NIP <span class="text-red-500">*</span></label>
            <input type="text" name="nip" placeholder="Masukkan NIP Anda" value="{{ old('nip', $user->nip) }}" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            @error('nip')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Editable fields --}}
        @foreach ([
            'name' => 'Nama Lengkap',
            'email' => 'Email',
        ] as $field => $label)
            <div>
                <label class="block font-semibold text-sm mb-2">
                    {{ $label }} <span class="text-red-500">*</span>
                </label>
                <input
                    type="{{ $field === 'email' ? 'email' : 'text' }}"
                    name="{{ $field }}"
                    value="{{ old($field, $user->$field) }}"
                    class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]"
                    placeholder="Masukkan {{ strtolower($label) }} Anda"
                    required
                >
                @error($field)
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        @endforeach


        {{-- Foto --}}
        <div>
            <label class="block font-semibold text-sm mb-2">Foto Profil</label>
            <input type="file" name="foto" accept="image/*" class="w-full p-3 rounded-lg border text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]">
            @error('foto')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
            @if ($user->foto)
                <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" class="h-24 mt-3 rounded-lg shadow-md object-cover w-24">
            @endif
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
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        padding: 0.5rem 1.25rem;
        border: 1px solid #2563EB;
        color: #2563EB;
        border-radius: 0.5rem;
        background-color: transparent;
        cursor: pointer;
        transition: background-color 0.2s, color 0.2s;
        margin-right: 0.75rem; /* Jarak ke tombol simpan */
    }
    .btn-cancel:hover {
        background-color: #2563EB;
        color: white;
    }

    .btn-confirm {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        padding: 0.5rem 1.25rem;
        background-color: #2563EB;
        color: white;
        border-radius: 0.5rem;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .btn-confirm:hover {
        background-color: #1D4ED8;
    }
</style>

@endsection
