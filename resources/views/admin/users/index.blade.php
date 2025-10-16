@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('title-page', 'Manajemen Pengguna')
@section('content')
@include('components.navigation_user')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Daftar Pengguna</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    @php
    function sortIcon($column, $sortBy, $sortDirection) {
        if ($column === $sortBy) {
            return $sortDirection === 'asc' 
                ? '↑↓' : '↓↑';
            }
        return '↑↓' ;
    }

    function sortUrl($column, $sortBy, $sortDirection) {
        $direction = 'asc';
        if ($column === $sortBy && $sortDirection === 'asc') {
            $direction = 'desc';
        }
        return request()->fullUrlWithQuery(['sortBy' => $column, 'sortDirection' => $direction, 'page' => 1]);
    }
    @endphp

    <form method="GET" action="{{ route('users.index') }}" class="flex flex-col sm:flex-row justify-between gap-4 mb-5">    
        {{-- KIRI: Tampilkan [jumlah] data --}}
        <div class="flex items-center space-x-2">
            <span class="text-xs text-gray-700">Tampilkan</span>
            <div class="relative">
                <select name="perPage" id="perPage" onchange="this.form.submit()" class="w-20 text-center appearance-none text-xs py-2 pr-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] bg-white">
                    @foreach([10, 25, 50, 100] as $count)
                        <option value="{{ $count }}" {{ (string)request('perPage') === (string)$count ? 'selected' : '' }}>
                        {{ $count }}
                        </option>
                    @endforeach
                    <option value="all" {{ request('perPage') === 'all' ? 'selected' : '' }}>Semua</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-gray-500 ml-1">
                    <!-- Ikon satu baris atas-bawah -->
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4M16 15l-4 4-4-4" />
                    </svg>
                </div>
            </div>
            <span class="text-xs text-gray-700">Data</span>
        </div>

        {{-- KANAN: Search + Tambah --}}
        <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto items-end sm:items-center">
            <div class="relative w-full sm:w-64">
                <label class="sr-only" for="search">Cari</label>
                <input type="text" name="search" id="search" placeholder="Cari Pengguna"
                    value="{{ request('search') }}"
                    class="text-sm w-full p-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] transition">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
            </div>

            <button type="submit"
                class="text-sm px-4 py-2 border border-[#0F6EAC] text-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC]  hover:text-white transition">
                Cari
            </button>

            <a href="{{ route('users.create') }}"
                class="text-sm px-4 py-2 border-[#0F6EAC] rounded-lg bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200 whitespace-nowrap">
                + Tambah Pengguna
            </a>
        </div>
    </form>

    {{-- TABEL DATA PENGGUNA --}}
    <div class="overflow-x-auto rounded-md border border-gray-200 shadow-sm">
        <table class="min-w-full table-auto font-sans text-sm">
            <thead>
                <tr class="bg-gray-100 font-medium text-gray-700 text-center select-none">
                    <th class="px-4 py-2">No.</th>
                    <th class="px-4 py-2 cursor-pointer"
                        onclick="window.location='{{ sortUrl('nip', $sortBy, $sortDirection) }}'">
                        NIP {!! sortIcon('nip', $sortBy, $sortDirection) !!}
                    </th>
                    <th class="px-4 py-2 cursor-pointer"
                        onclick="window.location='{{ sortUrl('name', $sortBy, $sortDirection) }}'">
                        Nama Pengguna {!! sortIcon('name', $sortBy, $sortDirection) !!}
                    </th>
                    <th class="px-4 py-2 cursor-pointer"
                        onclick="window.location='{{ sortUrl('email', $sortBy, $sortDirection) }}'">
                        Email {!! sortIcon('email', $sortBy, $sortDirection) !!}
                    </th>
                    <th class="px-4 py-2 cursor-pointer"
                        onclick="window.location='{{ sortUrl('role', $sortBy, $sortDirection) }}'">
                        Role {!! sortIcon('role', $sortBy, $sortDirection) !!}
                    </th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr class="bg-white hover:bg-[#E6F2FA] border-b border-gray-200 text-center transition-colors duration-200">
                        <td class="px-3 py-2 text-sm">{{ $loop->iteration + ($users->firstItem() - 1) }}</td>
                        <td class="px-3 py-2 text-sm">{{ $user->nip }}</td>
                        <td class="px-3 py-2 text-sm">{{ $user->name }}</td>
                        <td class="px-3 py-2 text-sm">{{ $user->email }}</td>
                        <td class="px-3 py-2 text-sm">{{ $user->role }}</td>
                        <td class="px-3 py-2">
                            @if ($user->is_active)
                                <span class="bg-green-100 text-green-700 px-2 py-1 text-xs rounded-full font-medium">Aktif</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 text-xs rounded-full font-medium">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-2 h-full">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('users.edit', $user->id) }}"
                                    class="inline-flex items-center justify-center text-sm px-3 py-1 rounded-lg bg-blue-500 hover:bg-blue-600 text-white transition duration-200 ease-in-out min-w-[65px] h-[32px]">
                                    Edit
                                </a>
                                {{-- Tombol Aktif/Nonaktif --}}
                                <form action="{{ route('users.toggle', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengubah status akun ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="inline-flex items-center justify-center text-sm px-3 py-1 rounded-lg
                                        {{ $user->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }}
                                        text-white transition duration-200 ease-in-out min-w-[100px] h-[32px]">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500 italic">Tidak ada data pengguna ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mt-6 px-2 text-xs text-gray-600 select-none">
        <div class="mb-2 md:mb-0">
            Menampilkan <strong>{{ $users->firstItem() }}</strong> - <strong>{{ $users->lastItem() }}</strong> dari total <strong>{{ $users->total() }}</strong> pengguna
        </div>
        <div class="flex items-center space-x-2">
            @if (!$users->onFirstPage())
                <a href="{{ $users->previousPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC]  hover:text-white transition">Sebelumnya</a>
            @endif
            <span class="px-3 py-1 border border-[#0F6EAC] rounded bg-[#0F6EAC] text-white font-semibold">
                {{ $users->currentPage() }}
            </span>
            @if ($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] rounded bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200">Berikutnya</a>
            @endif
        </div>
    </div>
</div>
@endsection
