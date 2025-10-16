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
            @include('dokumen_kegiatan._navigasi_tahap', ['tahapAktif' => 3, 'id' => $kegiatan->id])
        </div>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    <form action="{{ route('kegiatan.update.tahap3', $kegiatan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="materi" class="block font-semibold text-sm mb-2">Unggah Materi <span class="text-red-500">*</span></label>
            <input type="file" name="materi" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>
        <div>
            <label for="daftar_hadir" class="block font-semibold text-sm mb-2">Unggah Daftar Hadir <span class="text-red-500">*</span></label>
            <input type="file" name="daftar_hadir" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>
        <div>
            <label for="notula" class="block font-semibold text-sm mb-2">Unggah Notula <span class="text-red-500">*</span></label>
            <input type="file" name="notula" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>
        <div>
            <label class="block font-semibold text-sm mb-2">Unggah Dokumentasi <span class="text-red-500">*</span></label>
            <small class="text-gray-500 text-xs block mt-1 mb-1">Format: PDF, DOC(X), JPG, PNG | Maks. 20MB</small>
            <div id="fileInputs">
                <input type="file" name="dokumentasi[]" accept=".pdf" class="w-full p-3 border rounded-lg shadow-sm text-sm mb-2 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
            </div>
            <button type="button" onclick="addFileInputDokumen()" class="text-xs ml-2 px-2 py-2 border-[#0F6EAC] rounded bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200"> + Tambah Dokumen</button>
        </div>


        {{-- Tambahkan field lainnya jika ada --}}

        <div class="flex justify-end gap-4 mt-6">
            <button type="submit" name="submit" value="draf3"
                class="bg-blue-600 text-white px-4 py-2 rounded shadow">Simpan Draf</button>
            <button type="submit" name="submit" value="ajukan"
                class="bg-green-600 text-white px-4 py-2 rounded shadow">Ajukan Validasi</button>
        </div>
    </form>
</div>
<script>
    function addFileInputDokumen() {
        const container = document.getElementById('fileInputs');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'dokumentasi[]';
        input.accept = '.pdf,.doc,.docx,.jpg,.jpeg,.png';
        input.className = 'w-full p-3 border rounded-lg shadow-sm text-sm mb-2 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]';
        container.appendChild(input);
    }
</script>
@endsection
