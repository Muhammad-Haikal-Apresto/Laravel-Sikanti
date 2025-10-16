@extends('layouts.app')
@section('title', 'Detail Dokumen Kegiatan')
@section('title-page', 'Detail Dokumen Kegiatan')
@section('content')
@include('components.navigation_sm')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Detail Dokumen Kegiatan</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <div class="overflow-x-auto">
        <table class="min-w-full table-auto text-sm">
            <tbody>
                <tr class="bg-gray-50 border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Nama Kegiatan</span>
                        <span class="px-1">:</span> 
                        <span>{{ $kegiatan->nama_kegiatan }}</span>
                    </td>
                </tr>
                <tr class="bg-white border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Tanggal Kegiatan</span>
                        <span class="px-1">:</span> 
                        <span>{{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d-m-Y') }}</span>
                    </td>
                </tr>
                <tr class="bg-gray-50 border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Ketua Kegiatan</span>
                        <span class="px-1">:</span> 
                        <span>{{ $kegiatan->ketua_kegiatan }}</span>
                    </td>
                </tr>
                <tr class="bg-white border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Tempat Kegiatan</span>
                        <span class="px-1">:</span> 
                        <span>{{ $kegiatan->tempat_kegiatan }}</span>
                    </td>
                </tr>
                <tr class="bg-gray-50 border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Kelompok Kepakaran Layanan Profesional</span>
                        <span class="px-1">:</span> 
                        <span>{{ $kegiatan->kklp }}</span>
                    </td>
                </tr>
                @if ($catatanRevisi && $kegiatan->tahap !== 'finalisasi')
                <tr class="bg-white border-b" x-data="{ showModal: false }">
                    <td class="px-4 py-2 flex items-center justify-between">
                        <div class="flex">
                            <span class="w-40">Catatan Revisi</span>
                            <span class="px-1">:</span>
                            <button 
                                @click="showModal = true" 
                                class="text-blue-600 hover:underline text-sm"
                                type="button"
                            >
                                Lihat
                            </button>
                        </div>

                        <!-- Modal -->
                        <div 
                            x-show="showModal" 
                            x-cloak
                            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                        >
                            <div class="bg-gray-50 border-b rounded-lg shadow-lg max-w-md w-full p-6 relative">
                                <h2 class="text-lg font-semibold mb-4">Catatan Revisi</h2>
                                <p class="text-sm text-gray-700">
                                    {{ $catatanRevisi->catatan }}
                                </p>
                                <button 
                                    @click="showModal = false" 
                                    class="absolute top-2 right-2 text-gray-500 hover:text-red-500"
                                    type="button"
                                >
                                    ✖
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @endif
                <tr class="bg-gray-50 border-b">
                    <td class="px-4 py-2 flex items-center">
                        <span class="w-40">Riwayat Revisi</span>
                        <span class="px-1">:</span> 
                        <a href="{{ route('validasi.riwayat', ['kegiatan' => $kegiatan->id]) }}" class="text-blue-600 hover:underline text-sm">Lihat Riwayat</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-10">
        <h3 class="text-sm font-semibold mb-4 text-gray-700">Dokumen Perencanaan:</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            @php
                $dokumenPerencanaan = [
                    'proposal' => $kegiatan->proposal,
                    'kerangka_acuan_kerja' => $kegiatan->kerangka_acuan_kerja,
                    'rencana_anggaran_biaya' => $kegiatan->rencana_anggaran_biaya,
                ];

                $labelDokumen = [
                    'proposal' => 'Proposal',
                    'kerangka_acuan_kerja' => 'KAK',
                    'rencana_anggaran_biaya' => 'RAB',
                ];

                $iconMap = [
                    'pdf' => 'https://img.icons8.com/color/48/000000/pdf-2.png',
                    'doc' => 'https://img.icons8.com/color/48/000000/ms-word.png',
                    'docx' => 'https://img.icons8.com/color/48/000000/ms-word.png',
                    'default' => 'https://img.icons8.com/ios/50/000000/file.png'
                ];
            @endphp

            @forelse ($dokumenPerencanaan as $key => $filePath)
                @if ($filePath)
                    @php
                        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                        $fileUrl = Storage::exists('public/' . $filePath) 
                            ? Storage::url('public/' . $filePath) 
                            : asset('storage/' . $filePath); // fallback jika file langsung di 'storage/app/public'
                        $iconUrl = $iconMap[$extension] ?? $iconMap['default'];
                    @endphp

                    <a href="{{ $fileUrl }}" target="_blank" class="group bg-white border border-gray-200 rounded-xl p-4 flex flex-col items-center shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                        <img src="{{ $iconUrl }}" alt="File Icon" class="w-12 h-12 mb-3">
                        <p class="text-sm font-semibold text-gray-700 text-center group-hover:text-blue-600">
                            {{ $labelDokumen[$key] }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1 text-center truncate w-full">{{ basename($filePath) }}</p>
                    </a>
                @endif
            @empty
                <div class="bg-gray-100 border border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center justify-center text-center text-gray-500 col-span-full">
                    <div class="text-3xl mb-2">🚫</div>
                    <p class="text-sm font-semibold">Tidak ada dokumen perencanaan</p>
                    <p class="text-xs">Belum ada file yang diunggah</p>
                </div>
            @endforelse
        </div>
    </div>

    @if ($kegiatan->files->where('tahap', 1)->isNotEmpty())
        <div class="mt-6">
            <h3 class="text-sm font-semibold mb-4 text-gray-700">Dokumen Pendukung:</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                @php
                    $iconMap = [
                        'pdf' => 'https://img.icons8.com/color/48/000000/pdf-2.png',
                        'doc' => 'https://img.icons8.com/color/48/000000/ms-word.png',
                        'docx' => 'https://img.icons8.com/color/48/000000/ms-word.png',
                        'default' => 'https://img.icons8.com/ios/50/000000/file.png'
                    ];
                @endphp

                @foreach ($kegiatan->files->where('tahap', 1) as $file)
                    @php
                        $filePath = $file->path;
                        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                        $fileName = $file->original_name;
                        $fileUrl = Storage::url('public/' . $filePath);
                        $iconUrl = $iconMap[$extension] ?? $iconMap['default'];
                    @endphp

                    <a href="{{ $fileUrl }}" target="_blank" class="group bg-white border border-gray-200 rounded-xl p-4 flex flex-col items-center shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                        <img src="{{ $iconUrl }}" alt="File Icon" class="w-12 h-12 mb-3">
                        <p class="text-sm font-semibold text-gray-700 text-center group-hover:text-blue-600">Dokumen Pendukung</p>
                        <p class="text-xs text-gray-500 mt-1 text-center truncate w-full">{{ $fileName }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif


    @php
        $dokumenTahap2 = [
            'materi' => $kegiatan->materi,
            'daftar_hadir' => $kegiatan->daftar_hadir,
            'notula' => $kegiatan->notula,
        ];

        $labelDokumen = [
            'materi' => 'Materi',
            'daftar_hadir' => 'Daftar Hadir',
            'notula' => 'Notula',
        ];

        $dokumenTahap3 = $kegiatan->files->where('tahap', 3)->where('tipe', 'dokumentasi');

        $iconMap = [
            'pdf' => 'https://img.icons8.com/color/48/000000/pdf-2.png',
            'doc' => 'https://img.icons8.com/color/48/000000/ms-word.png',
            'docx' => 'https://img.icons8.com/color/48/000000/ms-word.png',
            'jpg' => 'https://img.icons8.com/color/48/000000/image.png',
            'jpeg' => 'https://img.icons8.com/color/48/000000/image.png',
            'png' => 'https://img.icons8.com/color/48/000000/image.png',
            'default' => 'https://img.icons8.com/ios/50/000000/file.png',
        ];

        $adaTahap2 = collect($dokumenTahap2)->filter()->isNotEmpty();
        $adaTahap3 = $dokumenTahap3->isNotEmpty();
    @endphp

    @if ($adaTahap2 || $adaTahap3)
        <div class="mt-10">
            <h3 class="text-sm font-semibold mb-4 text-gray-700">Dokumentasi:</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                {{-- Dokumen Tahap 2 --}}
                @foreach ($dokumenTahap2 as $key => $filePath)
                    @if ($filePath)
                        @php
                            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                            $fileUrl = Storage::exists('public/' . $filePath)
                                ? Storage::url('public/' . $filePath)
                                : asset('storage/' . $filePath);
                            $iconUrl = $iconMap[$extension] ?? $iconMap['default'];
                        @endphp

                        <a href="{{ $fileUrl }}" target="_blank" class="group bg-white border border-gray-200 rounded-xl p-4 flex flex-col items-center shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                            <img src="{{ $iconUrl }}" alt="File Icon" class="w-12 h-12 mb-3">
                            <p class="text-sm font-semibold text-gray-700 text-center group-hover:text-blue-600">{{ $labelDokumen[$key] }}</p>
                            <p class="text-xs text-gray-500 mt-1 text-center truncate w-full">{{ basename($filePath) }}</p>
                        </a>
                    @endif
                @endforeach

                {{-- Dokumen Tahap 3 --}}
                @foreach ($dokumenTahap3 as $file)
                    @php
                        $filePath = $file->path;
                        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                        $fileName = $file->original_name;
                        $fileUrl = Storage::exists('public/' . $filePath)
                            ? Storage::url('public/' . $filePath)
                            : asset('storage/' . $filePath);
                        $iconUrl = $iconMap[$extension] ?? $iconMap['default'];
                    @endphp

                    <a href="{{ $fileUrl }}" target="_blank" class="group bg-white border border-gray-200 rounded-xl p-4 flex flex-col items-center shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                        <img src="{{ $iconUrl }}" alt="File Icon" class="w-12 h-12 mb-3">
                        <p class="text-sm font-semibold text-gray-700 text-center group-hover:text-blue-600">Dokumentasi</p>
                        <p class="text-xs text-gray-500 mt-1 text-center truncate w-full">{{ $fileName }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if ($kegiatan->laporan_akhir)
        <div class="mt-10">
            <h3 class="text-sm font-semibold mb-4 text-gray-700">Laporan Akhir:</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                @php
                    $filePath = $kegiatan->laporan_akhir;
                    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    $fileUrl = Storage::exists('public/' . $filePath)
                        ? Storage::url('public/' . $filePath)
                        : asset('storage/' . $filePath);
                    $iconMap = [
                        'pdf' => 'https://img.icons8.com/color/48/000000/pdf-2.png',
                        'doc' => 'https://img.icons8.com/color/48/000000/ms-word.png',
                        'docx' => 'https://img.icons8.com/color/48/000000/ms-word.png',
                        'jpg' => 'https://img.icons8.com/color/48/000000/image.png',
                        'jpeg' => 'https://img.icons8.com/color/48/000000/image.png',
                        'png' => 'https://img.icons8.com/color/48/000000/image.png',
                        'default' => 'https://img.icons8.com/ios/50/000000/file.png',
                    ];
                    $iconUrl = $iconMap[$extension] ?? $iconMap['default'];
                @endphp

                <a href="{{ $fileUrl }}" target="_blank" class="group bg-white border border-gray-200 rounded-xl p-4 flex flex-col items-center shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                    <img src="{{ $iconUrl }}" alt="File Icon" class="w-12 h-12 mb-3">
                    <p class="text-sm font-semibold text-gray-700 text-center group-hover:text-blue-600">Laporan Akhir</p>
                    <p class="text-xs text-gray-500 mt-1 text-center truncate w-full">{{ basename($filePath) }}</p>
                </a>
            </div>
        </div>
    @endif
</div>

<div class="mt-10 mr-4 flex justify-end">
    @php
        $status = $kegiatan->status_global;
        $route = match(true) {
            Str::startsWith($status, 'R1') => route('kegiatan.revisi.tahap1', $kegiatan->id),
            Str::startsWith($status, 'R2') => route('kegiatan.revisi.tahap2', $kegiatan->id),
            Str::startsWith($status, 'R3') => route('kegiatan.revisi.tahap3', $kegiatan->id),
            Str::startsWith($status, 'R4') => route('kegiatan.revisi.tahap4', $kegiatan->id),
            default => null
        };
    @endphp

    @if($route)
    <a href="{{ $route }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#0F6EAC] text-white rounded-lg hover:bg-[#0c5b90] transition duration-200 shadow-md hover:shadow-lg text-sm">
        <span>Revisi</span>
        <svg class="w-4 h-4" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 21.5V17.25L16.2 4.075C16.4 3.89167 16.6208 3.75 16.8625 3.65C17.1042 3.55 17.3583 3.5 17.625 3.5C17.8917 3.5 18.15 3.55 18.4 3.65C18.65 3.75 18.8667 3.9 19.05 4.1L20.425 5.5C20.625 5.68333 20.7708 5.9 20.8625 6.15C20.9542 6.4 21 6.65 21 6.9C21 7.16667 20.9542 7.42083 20.8625 7.6625C20.7708 7.90417 20.625 8.125 20.425 8.325L7.25 21.5H3ZM17.6 8.3L19 6.9L17.6 5.5L16.2 6.9L17.6 8.3Z" fill="white"/>
        </svg>
    </a>
    @endif
</div>

<script>

    function submitValidasi(status) {
        document.getElementById('statusInput').value = status;
        document.getElementById('validasiForm').submit();
    }

    function openModal() {
        document.getElementById('revisiModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('revisiModal').classList.add('hidden');
    }

    function submitRevisi() {
        const catatan = document.getElementById('catatanTextarea').value;
        if (catatan.trim() === '') {
            alert('Catatan revisi harus diisi.');
            return;
        }

        document.getElementById('statusInput').value = 'revisi';
        document.getElementById('catatanInput').value = catatan;
        document.getElementById('validasiForm').submit();
    }
</script>
@endsection


@push('styles')
<style>
    /* Styling untuk tabel */
    table tr:nth-child(odd) {
        background-color: #f9fafb; /* Warna latar belakang untuk baris ganjil */
    }

    table tr:nth-child(even) {
        background-color: #ffffff; /* Warna latar belakang untuk baris genap */
    }

    table tr {
        border-bottom: 1px solid #e5e7eb; /* Garis pemisah antar baris */
    }

    /* Menambahkan jarak yang rapi antara label dan informasi */
    .flex span {
        display: inline-block;
        margin-right: 5px; /* Memberikan sedikit ruang antara label dan informasi */
    }

    .w-40 {
        width: 120px; /* Menetapkan lebar tetap untuk label agar sejajar */
    }

    /* Menambahkan ruang antara label dan titik dua untuk keseragaman */
    .px-1 {
        padding-left: 5px;
        padding-right: 5px;
    }
</style>
@endpush
