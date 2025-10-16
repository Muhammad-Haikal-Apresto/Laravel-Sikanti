@extends('layouts.app')
@section('title', 'Edit Dokumen Lainnya')
@section('title-page', 'Edit Dokumen Lainnya')
@section('content')
@include('components.navigation_dl')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Edit Dokumen Lainnya</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <form action="{{ url('/dokumen_lainnya/' . $dokumen->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Nomor Dokumen -->
        <div>
            <label class="block font-semibold text-sm mb-2">Nomor Dokumen <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_dokumen" value="{{ old('nomor_dokumen', $dokumen->nomor_dokumen) }}" class="w-full p-3 border rounded-lg shadow-sm text-xs focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <!-- Nama Dokumen -->
        <div>
            <label class="block font-semibold text-sm mb-2">Nama Dokumen <span class="text-red-500">*</span></label>
            <input type="text" name="nama_dokumen" value="{{ old('nama_dokumen', $dokumen->nama_dokumen) }}" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" required>
        </div>

        <!-- Tanggal Dokumen -->
        <div>
            <label class="block font-semibold text-sm mb-2">Tanggal Dokumen <span class="text-red-500">*</span></label>
            <input type="text" name="tanggal_dokumen" value="{{ \Carbon\Carbon::parse($dokumen->tanggal_dokumen)->format('Y-m-d') }}" class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]" readonly>
        </div>

        <!-- Unggah Dokumen -->
        <div>
            <label class="block font-semibold text-sm mb-2">Unggah Dokumen (Opsioanl)</span></label>
            <small class="text-gray-500 text-xs block mt-1 mb-1">Format: PDF, DOC(X), JPG, PNG | Maks. 20MB</small>
            <div id="fileInputs">
                <input type="file" name="file_dokumen[]" accept=".pdf" class="w-full p-3 border rounded-lg shadow-sm text-sm mb-2 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]">
            </div>
            <button type="button" onclick="addFileInputDokumen()" class="text-xs ml-2 px-2 py-2 border-[#0F6EAC] rounded bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200"> + Tambah Dokumen</button>
        </div>

        <!-- Tombol Simpan dan Batal -->
        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ url('/dokumen_lainnya') }}" 
            class="group flex items-center gap-2 text-sm px-5 py-2 border  border-[#0F6EAC] text-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC]  hover:text-white transition">
                Batal
            </a>
            <button type="submit"
                class="flex items-center gap-2 text-sm px-5 py-2 rounded-lg bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200">
                Simpan
            </button>
        </div>
    </form>
</div>
<script>
    function addFileInputDokumen() {
        const container = document.getElementById('fileInputs');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'file_dokumen[]';
        input.accept = '.pdf,.doc,.docx,.jpg,.jpeg,.png';
        input.className = 'w-full p-3 border rounded-lg shadow-sm text-sm mb-2 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]';
        container.appendChild(input);
    }
</script>
@endsection
