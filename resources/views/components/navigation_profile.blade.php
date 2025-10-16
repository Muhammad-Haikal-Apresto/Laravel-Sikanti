@php
    $breadcrumb = ['Profil']; // Memulai breadcrumb dengan 
    $url = request()->route()->getName(); // Mendapatkan nama route saat ini

    // Menambahkan breadcrumb sesuai route aktif
    if ($url === 'profile.show') {
        $breadcrumb[] = 'Profil Saya';
    } elseif ($url === 'profile.edit') {
        $breadcrumb[] = 'Profil Saya';
        $breadcrumb[] = 'Edit Profil Saya';
    } elseif ($url === 'profile.password.edit') {
        $breadcrumb[] = 'Profil Saya';
        $breadcrumb[] = 'Edit Kata Sandi';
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
            {{-- (tidak bisa diklik, warna teks biasa) --}}
            <span class="text-gray-600">{{ $crumb }}</span>
        @elseif ($loop->last)
            {{-- Breadcrumb terakhir (aktif, tebal) --}}
            <span class="font-semibold text-gray-900">{{ $crumb }}</span>
        @else
            {{-- Breadcrumb lainnya (link klik) --}}
            <a href="{{ route('profile.show') }}" class="text-gray-900 transition duration-200 ease-in-out">
                {{ $crumb }}
            </a>
        @endif
    </li>
    @endforeach
        </ol>
    </nav>
@endif
