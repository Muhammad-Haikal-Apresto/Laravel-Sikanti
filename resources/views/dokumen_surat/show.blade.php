@extends('layouts.app')
@section('title', 'Detail Dokumen Surat')
@section('title-page', 'Detail Dokumen Surat')
@section('content')
@include('components.navigation_sm')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Detail Dokumen Surat</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <div class="overflow-x-auto">
        <table class="min-w-full table-auto text-sm">
            <tbody>
                <tr class="bg-gray-50 border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Nomor Surat</span>
                        <span class="px-1">:</span> 
                        <span>{{ $surat->nomor_surat }}</span>
                    </td>
                </tr>
                <tr class="bg-white border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Tanggal Surat</span>
                        <span class="px-1">:</span> 
                        <span>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d-m-Y') }}</span>
                    </td>
                </tr>
                <tr class="bg-gray-50 border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Instansi Pengirim</span>
                        <span class="px-1">:</span> 
                        <span>{{ $surat->instansi_pengirim }}</span>
                    </td>
                </tr>
                <tr class="bg-white border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Perihal Surat</span>
                        <span class="px-1">:</span> 
                        <span>{{ $surat->perihal }}</span>
                    </td>
                </tr>
                <tr class="bg-gray-50 border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Kategori Surat</span>
                        <span class="px-1">:</span> 
                        <span>{{ $surat->category?->nama_kategori }}</span>
                    </td>
                </tr>
                <tr class="bg-white border-b">
                    <td class="px-4 py-2 flex">
                        <span class="w-40">Jenis Layanan</span>
                        <span class="px-1">:</span> 
                        <span>{{ $surat->subCategory->nama_kategori ?? '-' }}</span>
                    </td>
                </tr>                
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <h3 class="text-sm font-semibold mb-4 text-gray-700">File Terlampir:</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            @php
                $iconMap = [
                    'pdf' => 'https://img.icons8.com/color/48/000000/pdf-2.png',
                    'doc' => 'https://img.icons8.com/color/48/000000/ms-word.png',
                    'docx' => 'https://img.icons8.com/color/48/000000/ms-word.png',
                    'default' => 'https://img.icons8.com/ios/50/000000/file.png'
                ];
            @endphp
    
            @forelse ($surat->files as $file)
                @php
                    $filePath = $file->path;
                    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    $fileName = $file->original_name;
                    $fileUrl = Storage::url('public/' . $filePath);
                    $iconUrl = $iconMap[$extension] ?? $iconMap['default'];
                @endphp
    
                <a href="{{ $fileUrl }}" target="_blank" class="group bg-white border border-gray-200 rounded-xl p-4 flex flex-col items-center shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                    <img src="{{ $iconUrl }}" alt="File Icon" class="w-12 h-12 mb-3">
                    <p class="text-sm font-semibold text-gray-700 text-center group-hover:text-blue-600">File Lampiran</p>
                    <p class="text-xs text-gray-500 mt-1 text-center truncate w-full">{{ $fileName }}</p>
                </a>
            @empty
                <div class="bg-gray-100 border border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center justify-center text-center text-gray-500 col-span-full">
                    <div class="text-3xl mb-2">🚫</div>
                    <p class="text-sm font-semibold">Tidak ada file terlampir</p>
                    <p class="text-xs">Belum ada file yang diunggah</p>
                </div>
            @endforelse
        </div>
    </div>
    
</div>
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