@extends('layouts.app')
@section('title', 'Tambah Dokumen Kegiatan')
@section('title-page', 'Tambah Dokumen Kegiatan')
@section('content')
@include('components.navigation_sm')

<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Tambah Dokumen Kegiatan</h2>
    <hr class="mt-2 border-gray-300 mb-10">

    <div class="flex justify-center mb-4">
        <div class="w-full max-w-4xl">
            @include('dokumen_kegiatan._navigasi_tahap', ['tahapAktif' => 1])
        </div>
    </div>

    <form method="POST" action="{{ route('kegiatan.store.tahap1') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
        <div>
            <label for="nomor_kegiatan" class="block font-semibold text-sm mb-2">Nomor Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_kegiatan" placeholder="Nomor Kegiatan" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>
        <div>
            <label for="nama_kegiatan" class="block font-semibold text-sm mb-2">Nama Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="nama_kegiatan" placeholder="Nama Kegiatan" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <div>
            <label for="tanggal_kegiatan" class="block font-semibold text-sm mb-2">Tanggal Kegiatan <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_kegiatan" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <div>
            <label for="ketua_kegiatan" class="block font-semibold text-sm mb-2">Ketua Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="ketua_kegiatan" placeholder="Ketua Kegiatan" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <div>
            <label for="tempat_kegiatan" class="block font-semibold text-sm mb-2">Tempat Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" name="tempat_kegiatan" placeholder="Tempat" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <div>
            <label for="tim_kerja" class="block font-semibold text-sm mb-2">Tim Kerja <span class="text-red-500">*</span></label>
            <input type="text" name="tim_kerja" placeholder="Tim Kerja" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <div>
            <label for="proposal" class="block font-semibold text-sm mb-2">Unggah Proposal <span class="text-red-500">*</span></label>
            <input type="file" name="proposal" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <div>
            <label for="kerangka_acuan_kerja" class="block font-semibold text-sm mb-2">Unggah Kerangka Acuan Kerja <span class="text-red-500">*</span></label>
            <input type="file" name="kerangka_acuan_kerja" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <div>
            <label for="rencana_anggaran_biaya" class="block font-semibold text-sm mb-2">Unggah Rencana Anggaran Biaya <span class="text-red-500">*</span></label>
            <input type="file" name="rencana_anggaran_biaya" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

    {{-- Tombol Aksi --}}
       <div class="flex justify-end gap-4 mt-6">
            <button type="submit" name="simpan" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Draf</button>
            <button type="submit" name="ajukan" class="bg-green-600 text-white px-4 py-2 rounded">Ajukan Validasi</button>
        </div>

    </form>
</div>
@endsection
