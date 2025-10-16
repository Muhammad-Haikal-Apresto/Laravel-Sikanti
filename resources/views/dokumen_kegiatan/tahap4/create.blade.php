@extends('layouts.app')
@section('title', 'Tambah Dokumen Kegiatan')
@section('title-page', 'Tambah Dokumen Kegiatan')
@section('content')


<div class="w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Tambah Dokumen Kegiatan</h2>
    <hr class="mt-2 border-gray-300 mb-10">

    <div class="flex justify-center mb-4">
        <div class="w-full max-w-4xl">
            @include('dokumen_kegiatan._navigasi_tahap', ['tahapAktif' => 4, 'id' => $kegiatan->id])
        </div>
    </div>

    <form method="POST" action="{{ route('kegiatan.store.tahap4', $kegiatan->id) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
        <div>
            <label for="laporan_akhir" class="block font-semibold text-sm mb-2">Unggah Laporan Akhir <span class="text-red-500">*</span></label>
            <input type="file" name="laporan_akhir" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>
        <div class="flex justify-end gap-4 mt-6">
            <button type="submit" name="submit" value="draf4"
                class="bg-blue-600 text-white px-4 py-2 rounded shadow">Simpan Draf</button>
            <button type="submit" name="submit" value="ajukan"
                class="bg-green-600 text-white px-4 py-2 rounded shadow">Ajukan Validasi</button>
        </div>

    </form>
</div>
@endsection
