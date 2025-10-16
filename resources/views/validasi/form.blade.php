@extends('layouts.app')
@section('title', 'Detail Dokumen Kegiatan')
@section('title-page', 'Detail Dokumen Kegiatan')
@section('content')
@include('components.navigation_sm')

<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Detail Dokumen Kegiatan</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    @php
         $role = Auth::user()->role;
    $tahap = match(true) {
        $role === 'Kepala Balai' || $role === 'Pejabat Pembuat Komitmen' => 1,
        $role === 'Satuan Pengawas Internal' && (
            str_starts_with($kegiatan->status_global, 'proses3') ||
            str_starts_with($kegiatan->status_global, 'R3') ||
            str_starts_with($kegiatan->status_global, 'V3')
        ) => 3,
        $role === 'Satuan Pengawas Internal' && (
            str_starts_with($kegiatan->status_global, 'proses2') ||
            str_starts_with($kegiatan->status_global, 'R2') ||
            str_starts_with($kegiatan->status_global, 'V2')
        ) => 2,
        $role === 'Pejabat Pelaporan' => 4,
        $role === 'Arsiparis' => 5,
        default => null
    };
@endphp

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
                <tr class="bg-white border-b">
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
<!-- Tombol Validasi -->
<div class="flex justify-end pr-6 mt-6">
    <form id="validasiForm" action="{{ route('validasi.store', ['kegiatan' => $kegiatan->id, 'tahap' => $tahap]) }}" method="POST" class="flex gap-3">
        @csrf
        <input type="hidden" name="status" id="statusInput">
        <input type="hidden" name="catatan" id="catatanInput">

        @if($role !== 'Arsiparis')
            <button type="button" onclick="openModal()" class="px-4 py-2 bg-white text-[#0F6EAC] border border-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC] hover:text-white transition duration-200 shadow-md hover:shadow-lg text-sm">
                Minta Revisi
            </button>
        @endif

        <button type="button" onclick="submitValidasi('validasi')" class="px-4 py-2 bg-[#0F6EAC] text-white rounded-lg hover:bg-[#0c5b90] transition duration-200 shadow-md hover:shadow-lg text-sm">
            Setujui Ajuan
        </button>
    </form>
</div>

<!-- Modal Catatan Revisi -->
<div id="revisiModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-lg font-semibold mb-4">Catatan Revisi</h2>
        <textarea 
            id="catatanTextarea" 
            class="w-full border border-gray-300 rounded p-2 mb-4" 
            rows="4" 
            placeholder="Tuliskan catatan revisi..."
        ></textarea>

        <div class="flex justify-end space-x-3">
            <button 
                onclick="closeModal()" 
                class="text-gray-600 hover:text-gray-800"
            >
                Batal
            </button>
            <button 
                onclick="submitRevisi()" 
                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
            >
                Kirim Revisi
            </button>
        </div>
    </div>
</div>
<script>
    function submitValidasi(status) {
    const form = document.getElementById('validasiForm');
    const input = document.getElementById('statusInput');

    if (!form || !input) {
        alert('Form tidak ditemukan');
        return;
    }

    input.value = status;
    form.submit();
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
