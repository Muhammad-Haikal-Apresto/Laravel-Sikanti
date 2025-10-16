@extends('layouts.app')
@section('content')
@section('title', 'Tambah Dokumen Surat')
@section('title-page', 'Tambah Dokumen Surat')
@include('components.navigation_sm')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Tambah Dokumen Surat</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    <form action="{{ url('/dokumen_surat') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Nomor Surat -->
        <div>
            <label for="nomor_surat" class="block font-semibold text-sm mb-2">Nomor Surat <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_surat" placeholder="Input nomor surat masuk"
                value="{{ old('nomor_surat') }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('nomor_surat') border-red-500 @enderror"
                required>
            @error('nomor_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Instansi Pengirim -->
        <div>
            <label for="instansi_pengirim" class="block font-semibold text-sm mb-2">Instansi Pengirim <span class="text-red-500">*</span></label>
            <select id="instansi_pengirim" name="instansi_pengirim"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('instansi_pengirim') border-red-500 @enderror"
                onchange="toggleInstansiInput(this)" required>
                <option value="">-- Pilih Instansi --</option>
                <option value="Badan Pengembangan dan Pembinaan Bahasa">Badan Pengembangan dan Pembinaan Bahasa</option>
                <option value="Balai Guru Penggerak Provinsi Jambi">Balai Guru Penggerak Provinsi Jambi</option>
                <option value="Balai Pelestarian Kebudayaan Provinsi Jambi">Balai Pelestarian Kebudayaan Provinsi Jambi</option>
                <option value="Balai Penjamin Mutu Pendidikan Provinsi Jambi">Balai Penjamin Mutu Pendidikan Provinsi Jambi</option>
                <option value="Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi">Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi</option>
                <option value="lainnya">Lainnya</option>
            </select>
            <input type="text" id="instansi_lainnya" name="instansi_pengirim"
                placeholder="Tulis nama instansi lain..."
                class="text-sm w-full p-3 border rounded-lg shadow-sm mt-2 hidden focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('instansi_pengirim') border-red-500 @enderror">
            @error('instansi_pengirim')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tanggal Surat -->
        <div>
            <label for="tanggal_surat" class="block font-semibold text-sm mb-2">Tanggal Surat <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_surat"
                value="{{ old('tanggal_surat') }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('tanggal_surat') border-red-500 @enderror"
                required>
            @error('tanggal_surat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Perihal -->
        <div>
            <label for="perihal" class="block font-semibold text-sm mb-2">Perihal Surat <span class="text-red-500">*</span></label>
            <input type="text" name="perihal" placeholder="Input perihal surat masuk"
                value="{{ old('perihal') }}"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('perihal') border-red-500 @enderror"
                required>
            @error('perihal')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Kategori -->
        <div>
            <label for="category_id" class="block font-semibold text-sm mb-2">Kategori <span class="text-red-500">*</span></label>
            <select id="category_id" name="category_id"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('category_id') border-red-500 @enderror"
                required onchange="onCategoryChange(this)">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories->where('parent_id', null) as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Sub Kategori -->
        <div id="sub_category_section" style="display:none;">
            <label for="sub_category" class="block font-semibold text-sm mb-2">Subkategori <span class="text-red-500">*</span></label>
            <select id="sub_category" name="sub_category_id"
                class="w-full p-3 border rounded-lg shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('sub_category_id') border-red-500 @enderror">
                <option value="">-- Pilih Subkategori --</option>
            </select>
            @error('sub_category_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Unggah Surat -->
        <div>
            <label class="block font-semibold text-sm mb-2">Unggah Dokumen <span class="text-red-500">*</span></label>
            <small class="text-gray-500 text-xs block mt-1 mb-1">Format: PDF, DOC(X), JPG, PNG | Maks. 20MB</small>
            <div id="fileInputs">
                <input type="file" name="unggah_surat[]" accept=".pdf" class="w-full p-3 border rounded-lg shadow-sm text-sm mb-2 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] @error('unggah_surat.*') border-red-500 @enderror" required>
            </div>
            @error('unggah_surat.*')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <button type="button" onclick="addFileInputDokumen()" class="text-xs ml-2 px-2 py-2 border-[#0F6EAC] rounded bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200"> + Tambah Dokumen</button>
        </div>

        <!-- Tombol Simpan dan Batal -->
        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ url('/dokumen_surat') }}" 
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

<!-- Script -->
<script>
    function toggleInstansiInput(select) {
        const lainnyaInput = document.getElementById('instansi_lainnya');
        if (select.value === 'lainnya') {
            lainnyaInput.classList.remove('hidden');
            lainnyaInput.name = "instansi_pengirim";
            select.name = "";
        } else {
            lainnyaInput.classList.add('hidden');
            lainnyaInput.name = "";
            select.name = "instansi_pengirim";
        }
    }

    function addFileInputDokumen() {
        const container = document.getElementById('fileInputs');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'unggah_surat[]';
        input.accept = '.pdf,.doc,.docx,.jpg,.jpeg,.png';
        input.className = 'w-full p-3 border rounded-lg shadow-sm text-sm mb-2 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]';
        container.appendChild(input);
    }

    const categories = @json($categories);

    function onCategoryChange(select) {
        const selectedCategoryId = parseInt(select.value);
        const subCategorySection = document.getElementById('sub_category_section');
        const subCategorySelect = document.getElementById('sub_category');

        // Kosongkan opsi lama
        subCategorySelect.innerHTML = '<option value="">-- Pilih Subkategori --</option>';

        if (!selectedCategoryId) {
            subCategorySection.style.display = 'none';
            subCategorySelect.required = false;
            return;
        }

        const selectedCategory = categories.find(cat => cat.id === selectedCategoryId);

        if (selectedCategory && selectedCategory.children.length > 0) {
            selectedCategory.children.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.textContent = sub.nama_kategori;
                subCategorySelect.appendChild(option);
            });
            subCategorySection.style.display = 'block';
            subCategorySelect.required = true;
        } else {
            subCategorySection.style.display = 'none';
            subCategorySelect.required = false;
        }
    }
</script>
@endsection
