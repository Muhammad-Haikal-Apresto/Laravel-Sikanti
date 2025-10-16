@extends('layouts.app')
@section('title', 'Profil Saya')
@section('title-page', 'Profil Saya')
@section('content')
@include('components.navigation_profile')

<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-12">

    @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                // Gunakan html agar bisa custom isi dengan judul dan pesan
                html: `
                    <div style="font-weight: 700; font-size: 18px; color: #69C429; margin-bottom: 6px;">
                        Sukses!
                    </div>
                    <div>{{ session('success') }}</div>
                `,
                // icon tetap bisa dipakai tapi akan muncul di atas text default, jadi kalau mau hapus icon ini juga boleh
                icon: 'success',
                customClass: {
                    popup: 'custom-swal-popup'
                }
            });
        </script>

        <style>
            .swal2-timer-progress-bar {
                background-color: #69C429 !important;
            }
            /* Border kiri hijau tebal */
            .custom-swal-popup {
                border-left: 6px solid #69C429 !important;
                box-shadow: 0 4px 10px rgba(105, 196, 41, 0.3);
                border-radius: 4px !important;
            }
        </style>
    @endif

    <div class="flex items-center justify-between flex-wrap gap-6">
        <div class="flex items-center space-x-6">
            <img 
                src="{{ $user->foto ? asset('storage/' . $user->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" 
                class="h-20 w-20 rounded-full object-cover border-4 border-[#0F6EAC] shadow-md transition-transform duration-300 hover:scale-105" 
                alt="Foto Profil">

            <div>
                <h2 class="text-2xl font-semibold text-gray-900 tracking-tight">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500 capitalize">{{ ucfirst($user->role) }}</p>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('profile.edit') }}" 
            class="px-3 py-2 bg-white text-[#0F6EAC] border border-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC] hover:text-white transition duration-200 shadow-md hover:shadow-lg text-sm">
                Edit Profil
            </a>
            <a href="{{ route('profile.password.edit') }}" 
            class="px-3 py-2 bg-[#0F6EAC] text-white rounded-lg hover:bg-[#0c5b90] transition duration-200 shadow-md hover:shadow-lg text-sm">
                Edit Kata Sandi
            </a>
        </div>
    </div>

    <div class="mt-7 overflow-x-auto rounded-md border border-gray-200 shadow-sm">
        <table class="min-w-full table-auto font-sans text-sm">
            <tbody class="divide-y divide-gray-200">
                @php
                    $data = [
                        'NIP' => $user->nip,
                        'Nama' => $user->name,
                        'Email' => $user->email,
                        'Role' => ucfirst($user->role),
                    ];
                @endphp

                @foreach ($data as $label => $value)
                <tr class="{{ $loop->even ? 'bg-white' : 'bg-gray-100' }} hover:bg-blue-50 transition">
                    <td class="px-5 py-3 font-medium text-gray-600 whitespace-nowrap w-1/5">
                        {{ $label }}
                    </td>
                    <td class="px-2 py-3 text-gray-400 w-[1%]">:</td>
                    <td class="px-4 py-3 text-gray-800">{!! $value !!}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection