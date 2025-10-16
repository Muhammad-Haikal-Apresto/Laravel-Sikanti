@extends('layouts.app')
@section('title', 'Riwayat')
@section('title-page', 'Riwayat')
@section('content')
@include('components.navigation_dl')

<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Riwayat Revisi</h2>
    <hr class="mt-2 border-gray-300 mb-7">

        <!-- Filter Form -->
    <form method="GET" action="{{ route('kegiatan.monitoring') }}" class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-4">
        <div class="flex flex-col sm:flex-row sm:items-end gap-3">
            <!-- PerPage -->
            <div class="ml-3 flex items-center space-x-2">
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
        </div>

        <!-- Search -->
        <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto items-end sm:items-center">
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" id="search" placeholder="Cari Dokumen"
                    value="{{ request('search') }}"
                    class="text-sm w-full p-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
            </div>

            <button type="submit"
                class="mr-6 text-sm px-4 py-2  text-white rounded-lg bg-[#0F6EAC]">
                Cari
            </button>
        </div>
    </form>

    <div class="overflow-x-auto rounded-md border border-gray-200 shadow-sm">
        <table class="min-w-full table-auto font-sans text-sm">
            <thead>
                <tr class="bg-gray-100 font-medium text-gray-700 text-center select-none">
                    <th class="px-4 py-2">No.</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Tahapan</th>
                    <th class="px-4 py-2">Catatan</th>
                    <th class="px-4 py-2">Pelaku</th>
                </tr>
            </thead>
           <tbody>
                @php
                    $revisiCount = [];
                @endphp

                @forelse ($riwayat as $entry)
                    @php
                        // Hitung revisi keberapa per tahap
                        $key = 'tahap_'.$entry->tahap;
                        if (!isset($revisiCount[$key])) $revisiCount[$key] = 0;
                        if ($entry->status === 'revisi') $revisiCount[$key]++;

                        // Tentukan label status
                        $statusLabel = $entry->status === 'revisi'
                            ? 'Revisi ' . $revisiCount[$key]
                            : 'Final';
                    @endphp
                    <tr class="border-b hover:bg-gray-50 text-sm text-center">
                        <td class="px-4 py-2 text-sm">{{ $loop->iteration + ($riwayat->firstItem() - 1) }}</td>
                        <td class="px-4 py-2 text-sm">{{ \Carbon\Carbon::parse($entry->created_at)->format('d-m-Y H:i') }}</td>
                        <td class="px-4 py-2 text-sm">Tahap {{ $entry->tahap }} - {{ $statusLabel }}</td>
                        <td class="px-4 py-2 text-sm">
                            {{ $entry->catatan ? $entry->catatan : '-' }}
                        </td>
                        <td class="px-3 py-2 text-center">
                            <span class="inline-flex items-center justify-center w-56 py-2 text-sm rounded-full bg-[#0F6EAC] text-white">
                                {{ $entry->peran ?? '-' }}
                            </span>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">Belum ada riwayat validasi atau revisi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Pagination (Perbaikan variabel: $kegiatan → $kegiatanList) -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mt-6 px-2 text-xs text-gray-600 select-none">
        <div class="mb-2 md:mb-0">
            Menampilkan <strong>{{ $riwayat->firstItem() }}</strong> - <strong>{{ $riwayat->lastItem() }}</strong> dari total <strong>{{ $riwayat->total() }}</strong> riwayat
        </div>
        <div class="flex items-center space-x-2">
            @if (!$riwayat->onFirstPage())
                <a href="{{ $riwayat->previousPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC]  hover:text-white transition">Sebelumnya</a>
            @endif
            <span class="px-3 py-1 border border-[#0F6EAC] rounded bg-[#0F6EAC] text-white font-semibold">
                {{ $riwayat->currentPage() }}
            </span>
            @if ($riwayat->hasMorePages())
                <a href="{{ $riwayat->nextPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] rounded bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200">Berikutnya</a>
            @endif
        </div>
    </div>
</div>
@endsection