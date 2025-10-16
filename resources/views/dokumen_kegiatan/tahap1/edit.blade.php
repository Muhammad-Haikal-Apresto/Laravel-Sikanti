@extends('layouts.app')
@section('title', 'Edit Dokumen Kegiatan')
@section('title-page', 'Edit Dokumen Kegiatan')
@section('content')
@include('components.navigation_sm')

<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Edit Dokumen Kegiatan</h2>
    <hr class="mt-2 border-gray-300 mb-10">

    <div class="flex justify-center mb-4">
        <div class="w-full max-w-4xl">
            @include('dokumen_kegiatan._navigasi_tahap', ['tahapAktif' => 1])
        </div>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    <form action="{{ route('kegiatan.update.tahap1', $kegiatan->id) }}" enctype="multipart/form-data" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="nomor_kegiatan" class="block font-semibold text-sm mb-2">Nama Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_kegiatan" id="nomor_kegiatan" value="{{ old('nomor_kegiatan', $kegiatan->nomor_kegiatan) }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('nomor_kegiatan') border-red-500 @enderror" required>
            @error('nomor_kegiatan')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="nama_kegiatan" class="block font-semibold text-sm mb-2">Nama Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="nama_kegiatan" id="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('nama_kegiatan') border-red-500 @enderror" required>
            @error('nama_kegiatan')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="tanggal_kegiatan" class="block font-semibold text-sm mb-2">Tanggal Kegiatan <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $kegiatan->tanggal_kegiatan) }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('tanggal_kegiatan') border-red-500 @enderror" required>
            @error('tanggal_kegiatan')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="ketua_kegiatan" class="block font-semibold text-sm mb-2">Ketua Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="ketua_kegiatan" id="ketua_kegiatan" value="{{ old('ketua_kegiatan', $kegiatan->ketua_kegiatan) }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('ketua_kegiatan') border-red-500 @enderror" required>
            @error('ketua_kegiatan')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="tempat_kegiatan" class="block font-semibold text-sm mb-2">Tempat Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="tempat_kegiatan" id="tempat_kegiatan" value="{{ old('tempat_kegiatan', $kegiatan->tempat_kegiatan) }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('tempat_kegiatan') border-red-500 @enderror" required>
            @error('tempat_kegiatan')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="tim_kerja" class="block font-semibold text-sm mb-2">Tim Kerja <span class="text-red-500">*</span></label>
            <input type="text" name="tim_kerja" id="tim_kerja" value="{{ old('tim_kerja', $kegiatan->tim_kerja) }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('tim_kerja') border-red-500 @enderror" required>
            @error('tim_kerja')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="proposal" class="block font-semibold text-sm mb-2">Unggah Proposal <span class="text-red-500">*</span></label>
            <input type="file" name="proposal" id="proposal"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('proposal') border-red-500 @enderror" required>
            @error('proposal')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="kerangka_acuan_kerja" class="block font-semibold text-sm mb-2">Unggah Kerangka Acuan Kerja <span class="text-red-500">*</span></label>
            <input type="file" name="kerangka_acuan_kerja" id="kerangka_acuan_kerja"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('kerangka_acuan_kerja') border-red-500 @enderror" required>
            @error('kerangka_acuan_kerja')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="rencana_anggaran_biaya" class="block font-semibold text-sm mb-2">Unggah Rencana Anggaran Biaya <span class="text-red-500">*</span></label>
            <input type="file" name="rencana_anggaran_biaya" id="rencana_anggaran_biaya"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('rencana_anggaran_biaya') border-red-500 @enderror" required>
            @error('rencana_anggaran_biaya')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex justify-end gap-4 mt-6">
            <button type="submit" name="submit" value="draf"
                class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-gray-700">Simpan Draf</button>
            <button type="submit" name="submit" value="ajukan"
                class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Ajukan Validasi</button>
        </div>
    </form>
</div>
@endsection
