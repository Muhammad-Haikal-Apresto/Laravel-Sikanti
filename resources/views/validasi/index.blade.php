@extends('layouts.app')

@section('title', 'Validasi Kegiatan')
@section('title-page', 'Validasi Kegiatan')

@section('content')
    @include('components.navigation_sm')

    <div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
        <h2 class="text-xl font-bold mb-2">Daftar Validasi ({{ Auth::user()->role }})</h2>
        <hr class="mt-2 border-gray-300 mb-7">

            <form method="GET" class="ml-4 mr-4 flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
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

                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto items-end">
                    <div class="relative w-full sm:w-64">
                        <label class="sr-only" for="search">Cari</label>
                        <input type="text" name="search" id="search" placeholder="Cari Dokumen"
                            value="{{ request('search') }}"
                            class="text-sm w-full p-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] transition">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                    </div>
                    <button type="submit"
                        class="text-sm px-4 py-2 border border-[#0F6EAC] text-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC] hover:text-white transition">
                        Cari
                    </button>
                </div>
            </form>

            <div class="space-y-6">
                @foreach($kegiatan as $item)
                    @php
                        $role = Auth::user()->role;
                        $status = $item->status_global;
                        $tahap = match(true) {
                            $role === 'Kepala Balai' || $role === 'Pejabat Pembuat Komitmen' => 1,
                            $role === 'Satuan Pengawas Internal' && (
                                str_starts_with($status, 'proses3') ||
                                str_starts_with($status, 'R3') ||
                                str_starts_with($status, 'V3')
                            ) => 3,
                            $role === 'Satuan Pengawas Internal' && (
                                str_starts_with($status, 'proses2') ||
                                str_starts_with($status, 'R2') ||
                                str_starts_with($status, 'V2')
                            ) => 2,
                            $role === 'Pejabat Pelaporan' => 4,
                            $role === 'Arsiparis' => 5,
                            default => 0
                        };
                        $nama_tahap = match($tahap) {
                            1 => 'Tahapan Perencanaan',
                            2 => 'Tahapan Pendukung',
                            3 => 'Tahapan Dokumentasi',
                            4 => 'Tahapan Pelaporan',
                            5 => 'Tahapan Pengarsipan',
                            default => 'Tidak Dikenal'
                        };
                        $sudahValidasi = $item->validasiKegiatan
                            ->where('peran', $role)
                            ->where('tahap', $tahap)
                            ->where('status', 'validasi')
                            ->isNotEmpty();
                    @endphp

                    <div class="bg-white border border-[#0F6EAC] rounded-lg shadow-sm p-5 space-y-4">
                        <div>
                            <h2 class="text-base font-semibold text-gray-800">{{ $nama_tahap }}</h2>
                            <p class="text-sm text-gray-500">Tujuan: {{ $role }}</p>
                        </div>

                        <hr>

                        <div class="flex justify-between items-center flex-wrap gap-3">
                            <div class="space-y-1">
                                <p class="text-base font-bold text-gray-800">{{ $item->nomor_kegiatan }}</p>
                                <p class="text-sm text-gray-600">{{ $item->ketua_kegiatan }}</p>
                            </div>

                            <div class="flex items-center space-x-4">
                                <p class="text-sm font-bold text-gray-500">
                                    Tanggal unggah<br>
                                    {{ $item->created_at->translatedFormat('l, d M Y') }}
                                </p>

                                @if($tahap > 0)
                                    @if($sudahValidasi)
                                        <span class="text-sm px-4 py-2 rounded bg-green-600 text-white cursor-not-allowed">
                                            Sudah Divalidasi
                                        </span>
                                    @else
                                        <a href="{{ route('validasi.form', ['kegiatan' => $item->id, 'tahap' => $tahap]) }}"
                                            class="text-sm px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
                                            Belum Divalidasi
                                        </a>
                                    @endif
                                @else
                                    <p class="text-gray-400 italic">Peran tidak dikenali</p>
                                @endif
                            </div>
                        </div>

                        <hr>

                        <div>
                            <p class="text-sm font-bold text-gray-600">
                                {{ $item->tempat_kegiatan }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($kegiatan->isEmpty())
            <p class="text-gray-500">Tidak ada kegiatan yang menunggu validasi saat ini.</p>
        @else

<div class="flex flex-col md:flex-row justify-between items-center mt-6 text-xs text-gray-600">
            <div>
                Menampilkan <strong>{{ $kegiatan->firstItem() }}</strong> - <strong>{{ $kegiatan->lastItem() }}</strong> dari total <strong>{{ $kegiatan->total() }}</strong> kegiatan
            </div>
            <div class="flex items-center space-x-2 mt-2 md:mt-0">
                @if (!$kegiatan->onFirstPage())
                    <a href="{{ $kegiatan->previousPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC] hover:text-white">Sebelumnya</a>
                @endif
                <span class="px-3 py-1 border border-[#0F6EAC] bg-[#0F6EAC] text-white rounded font-semibold">
                    {{ $kegiatan->currentPage() }}
                </span>
                @if ($kegiatan->hasMorePages())
                    <a href="{{ $kegiatan->nextPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC] hover:text-white">Berikutnya</a>
                @endif
            </div>
        </div>
        @endif
    </div>
@endsection
