@extends('layouts.app')
@section('title', 'Edit Dokumen Kegiatan')
@section('title-page', 'Edit Dokumen Kegiatan')
@section('content')

<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Edit Dokumen Kegiatan</h2>
    <hr class="mt-2 border-gray-300 mb-10">


    <div class="flex justify-end gap-4 mt-6">
        <div class="w-full max-w-4xl">
            @include('dokumen_kegiatan._navigasi_tahap', ['tahapAktif' => 4, 'id' => $kegiatan->id])
        </div>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    <form action="{{ route('kegiatan.revisi.submit.tahap4', $kegiatan->id) }}" enctype="multipart/form-data" method="POST" class="space-y-6">
        @csrf

        <div>
            <label for="laporan_akhir" class="block font-semibold text-sm mb-2">Unggah Laporan Akhir <span class="text-red-500">*</span></label>
            <input type="file" name="laporan_akhir" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>
        <div class="flex justify-end gap-4 mt-6">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Ajukan Validasi</button>
        </div>
    </form>
</div>
@endsection
