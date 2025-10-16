@extends('layouts.app')
@section('title', 'Monitoring Kegiatan')
@section('title-page', 'Monitoring Kegiatan')
@section('content')
@include('components.navigation_dl')

<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Monitoring Kegiatan</h2>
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
                    <th class="px-3 py-6">No.</th>
                    <th class="px-3 py-6">Nomor Kegiatan</th>
                    <th class="px-3 py-6">Tahap Perencanaan</th>
                    <th class="px-3 py-6">Tahap Pendukung</th>
                    <th class="px-3 py-6">Tahap Dokumentasi</th>
                    <th class="px-3 py-6">Tahap Pelaporan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatanList as $kegiatan)
                    @php
                        // Tahap 1
                        $v1_kepala = $kegiatan->validasiKegiatan->where('tahap', 1)->where('peran', 'Kepala Balai')->where('status', 'validasi')->first();
                        $v1_ppk    = $kegiatan->validasiKegiatan->where('tahap', 1)->where('peran', 'Pejabat Pembuat Komitmen')->where('status', 'validasi')->first();
                        $tahap1_valid = $v1_kepala && $v1_ppk;

                        // Tahap 2
                        $v2_spi = $kegiatan->validasiKegiatan->where('tahap', 2)->where('peran', 'Satuan Pengawas Internal')->where('status', 'validasi')->first();
                        $tahap2_valid = $tahap1_valid && $v2_spi;

                        // Tahap 3
                        $v3_spi = $kegiatan->validasiKegiatan->where('tahap', 3)->where('peran', 'Satuan Pengawas Internal')->where('status', 'validasi')->first();
                        $tahap3_valid = $tahap2_valid && $v3_spi;

                        // Tahap 4
                        $v4_pelaporan = $kegiatan->validasiKegiatan->where('tahap', 4)->where('peran', 'Pejabat Pelaporan')->where('status', 'validasi')->first();
                        $tahap4_valid = $tahap3_valid && $v4_pelaporan;
                    @endphp
                    <tr class="border-b hover:bg-gray-50 text-sm text-center">
                        <td class="px-3 py-6 text-sm">{{ $loop->iteration + ($kegiatanList->firstItem() - 1) }}</td>
                        <td>{{ $kegiatan->nomor_kegiatan }}</td>
                        {{-- Tahap 1 --}}
                        <td class="px-3 py-6 text-sm">
                            @if ($kegiatan->status_global === 'proses')
                                <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-[#0F6EAC] text-white rounded-md">
                                    Proses
                                </span>
                            @elseif ($kegiatan->status_global === 'R1.Kepala' || $kegiatan->status_global === 'R1.PPK')
                                @if (in_array(Auth::user()->role, ['Admin', 'Pegawai']))
                                    <a href="{{ route('kegiatan.revisi.tahap1', $kegiatan->id) }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-red-500 text-white rounded-md">
                                        Revisi Diperlukan
                                    </a>
                                @else
                                    <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-red-500 text-white rounded-md">
                                        Revisi Diperlukan
                                    </span>
                                @endif
                            @elseif ($tahap1_valid)
                                <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-green-500 text-white rounded-md">
                                    Sudah Divalidasi
                                </span>
                            @else
                                <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-gray-500 text-white rounded-md">
                                    Menunggu
                                </span>
                            @endif
                        </td>
                        {{-- Tahap 2 --}}
                        <td class="px-3 py-6 text-sm">
                            @if (!$tahap1_valid)
                                <span class="inline-flex items-center text-sm font-semibold text-gray-700">
                                    Belum Tersedia
                                </span>
                            @elseif (!$v2_spi)
                                @if(str_contains($kegiatan->status_global, 'R2'))
                                    @if (in_array(Auth::user()->role, ['Admin', 'Pegawai']))
                                        <a href="{{ route('kegiatan.revisi.tahap2', $kegiatan->id) }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-red-500 text-white rounded-md">
                                            Revisi Diperlukan
                                        </a>
                                    @else
                                        <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-red-500 text-white rounded-md">
                                            Revisi Diperlukan
                                        </span>
                                    @endif
                                @elseif(str_contains($kegiatan->status_global, 'proses2'))
                                    <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-[#0F6EAC] text-white rounded-md">
                                        Proses
                                    </span>
                                @else
                                    @if (in_array(Auth::user()->role, ['Admin', 'Pegawai']))
                                        <a href="{{ route('kegiatan.tahap2', $kegiatan->id) }}" class="text-sm text-green-700 underline hover:text-green-800">
                                            Lanjut Unggah
                                        </a>
                                    @else
                                        <span class="text-sm text-green-700 underline hover:text-green-800">
                                            Lanjut Unggah
                                        </span>
                                    @endif
                                @endif
                            @else
                                <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-green-500 text-white rounded-md">
                                    Sudah Divalidasi
                                </span>
                            @endif
                        </td>
                        {{-- Tahap 3 --}}
                        <td class="px-3 py-6 text-sm">
                            @if (!$tahap2_valid)
                                <span class="inline-flex items-center text-sm font-semibold text-gray-700">
                                    Belum Tersedia
                                </span>
                            @elseif (!$v3_spi)
                                @if(str_contains($kegiatan->status_global, 'R3'))
                                    @if (in_array(Auth::user()->role, ['Admin', 'Pegawai']))
                                        <a href="{{ route('kegiatan.revisi.tahap3', $kegiatan->id) }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-red-500 text-white rounded-md">
                                            Revisi Diperlukan
                                        </a>
                                    @else
                                        <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-red-500 text-white rounded-md">
                                            Revisi Diperlukan
                                        </span>
                                    @endif
                                @elseif(str_contains($kegiatan->status_global, 'proses3'))
                                    <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-[#0F6EAC] text-white rounded-md">
                                        Proses
                                    </span>
                                @else
                                    @if (in_array(Auth::user()->role, ['Admin', 'Pegawai']))
                                        <a href="{{ route('kegiatan.tahap3', $kegiatan->id) }}" class="text-sm text-green-700 underline hover:text-green-800">
                                            Lanjut Unggah
                                        </a>
                                    @else
                                        <span class="text-sm text-green-700 underline hover:text-green-800">
                                            Lanjut Unggah
                                        </span>
                                    @endif
                                @endif
                            @else
                                <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-green-500 text-white rounded-md">
                                    Sudah Divalidasi
                                </span>
                            @endif
                        </td>
                        {{-- Tahap 4 --}}
                        <td class="px-3 py-6 text-sm">
                            @if (!$tahap3_valid)
                                <span class="inline-flex items-center text-sm font-semibold text-gray-700">
                                    Belum Tersedia
                                </span>
                            @elseif (!$v4_pelaporan)
                                @if(str_contains($kegiatan->status_global, 'R4'))
                                    @if (in_array(Auth::user()->role, ['Admin', 'Pegawai']))
                                        <a href="{{ route('kegiatan.revisi.tahap4', $kegiatan->id) }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-red-500 text-white rounded-md">
                                            Revisi Diperlukan
                                        </a>
                                    @else
                                        <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-red-500 text-white rounded-md">
                                            Revisi Diperlukan
                                        </span>
                                    @endif
                                @elseif(str_contains($kegiatan->status_global, 'proses4'))
                                    <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-[#0F6EAC] text-white rounded-md">
                                        Proses
                                    </span>
                                @else
                                    @if (in_array(Auth::user()->role, ['Admin', 'Pegawai']))
                                        <a href="{{ route('kegiatan.tahap4', $kegiatan->id) }}" class="text-sm text-green-700 underline hover:text-green-800">
                                            Lanjut Unggah
                                        </a>
                                    @else
                                        <span class="text-sm text-green-700 underline hover:text-green-800">
                                            Lanjut Unggah
                                        </span>
                                    @endif
                                @endif
                            @else
                                <span class="inline-flex items-center px-4 py-2 text-xs font-semibold bg-green-500 text-white rounded-md">
                                    Sudah Divalidasi
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500 italic">Tidak ada data ditemukan.</td>
                        </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Pagination (Perbaikan variabel: $kegiatan → $kegiatanList) -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mt-6 px-2 text-xs text-gray-600 select-none">
        <div class="mb-2 md:mb-0">
            Menampilkan <strong>{{ $kegiatanList->firstItem() }}</strong> - <strong>{{ $kegiatanList->lastItem() }}</strong> dari total <strong>{{ $kegiatanList->total() }}</strong> kegiatan
        </div>
        <div class="flex items-center space-x-2">
            @if (!$kegiatanList->onFirstPage())
                <a href="{{ $kegiatanList->previousPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC]  hover:text-white transition">Sebelumnya</a>
            @endif
            <span class="px-3 py-1 border border-[#0F6EAC] rounded bg-[#0F6EAC] text-white font-semibold">
                {{ $kegiatanList->currentPage() }}
            </span>
            @if ($kegiatanList->hasMorePages())
                <a href="{{ $kegiatanList->nextPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] rounded bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200">Berikutnya</a>
            @endif
        </div>
    </div>
</div>
@endsection