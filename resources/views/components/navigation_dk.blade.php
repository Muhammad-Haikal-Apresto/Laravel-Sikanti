@php
    $breadcrumb = ['Kegiatan']; // Memulai breadcrumb dengan "Dokumen"
    $url = request()->route()->getName(); // Mendapatkan nama route saat ini

    // Menambahkan breadcrumb sesuai route aktif
    if ($url === 'dokumen_lainnya.index') {
        $breadcrumb[] = 'Dokumen Lainnya';
    } elseif ($url === 'dokumen_lainnya.create') {
        $breadcrumb[] = 'Dokumen Lainnya';
        $breadcrumb[] = 'Tambah Dokumen Lainnya';
    } elseif ($url === 'dokumen_lainnya.show') {
        $breadcrumb[] = 'Dokumen Lainnya';
        $breadcrumb[] = 'Detail Dokumen Lainnya';
    } elseif ($url === 'dokumen_lainnya.edit') {
        $breadcrumb[] = 'Dokumen Lainnya';
        $breadcrumb[] = 'Edit Dokumen Lainnya';
    }
@endphp

@if (count($breadcrumb) > 0)
    <nav class="w-full text-sm text-gray-600 mb-4 bg-white px-4 py-2 rounded-lg shadow border border-gray-200">
        <ol class="list-reset flex items-center">
            @foreach ($breadcrumb as $index => $crumb)
    @if ($index > 0)
        <li class="mx-2 text-gray-400">›</li>
    @endif
    <li>
        @if ($index == 0)
            {{-- Dokumen (tidak bisa diklik, warna teks biasa) --}}
            <span class="text-gray-600">{{ $crumb }}</span>
        @elseif ($loop->last)
            {{-- Breadcrumb terakhir (aktif, tebal) --}}
            <span class="font-semibold text-gray-900">{{ $crumb }}</span>
        @else
            {{-- Breadcrumb lainnya (link klik) --}}
            <a href="{{ route('dokumen_lainnya.index') }}" class="text-gray-900 transition duration-200 ease-in-out">
                {{ $crumb }}
            </a>
        @endif
    </li>
    @endforeach
        </ol>
    </nav>
@endif
