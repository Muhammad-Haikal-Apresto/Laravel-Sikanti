@php
    $tahapAktif = $tahapAktif ?? 1;
    $id = $id ?? null;
    $steps = [
        1 => 'Perencanaan',
        2 => 'Pendukung',
        3 => 'Dokumentasi',
        4 => 'Pelaporan'
    ];
@endphp

<div class="flex justify-center">
    <div class="flex w-full max-w-3xl justify-between relative">
        @foreach ($steps as $step => $label)
            <div class="flex flex-col items-center flex-1 relative">
                {{-- Garis penghubung (kiri) --}}
                @if ($step !== 1)
                    <div class="absolute top-4 left-0 w-1/2 h-1 
                        {{ $step <= $tahapAktif ? 'bg-green-500' : 'bg-gray-300' }}">
                    </div>
                @endif

                {{-- Garis penghubung (kanan) --}}
                @if ($step !== count($steps))
                    <div class="absolute top-4 right-0 w-1/2 h-1 
                        {{ $step < $tahapAktif ? 'bg-green-500' : 'bg-gray-300' }}">
                    </div>
                @endif

                {{-- Lingkaran step --}}
                @if ($step < $tahapAktif)
                    <a href="{{ $id ? route("kegiatan.tahap$step", $id) : '#' }}"
                       class="flex items-center justify-center w-10 h-10 bg-green-500 text-white rounded-full z-10">
                        ✔
                    </a>
                @elseif ($step == $tahapAktif)
                    <div class="flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full z-10 font-bold">
                        {{ $step }}
                    </div>
                @else
                    <div class="flex items-center justify-center w-10 h-10 bg-gray-300 text-gray-700 rounded-full z-10">
                        {{ $step }}
                    </div>
                @endif

                {{-- Label --}}
                <div class="text-sm mt-2 text-center w-28">
                    {{ $label }}
                </div>
            </div>
        @endforeach
    </div>
</div>
