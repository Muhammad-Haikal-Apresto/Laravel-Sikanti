@extends('layouts.app')
@section('title', 'Arsip Inaktif')

@section('content')
<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Daftar Arsip Inaktif</h2>
    <hr class="mt-2 mb-6 border-gray-300">

    {{-- Filter --}}
    <form method="GET" action="{{ route('kegiatan.arsip_inaktif') }}" class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            {{-- Per Page --}}
            <div class="flex flex-col">
                <label for="perPage" class="text-xs text-gray-700 mb-1">Tampilkan</label>
                <div class="relative">
                    <select name="perPage" id="perPage" onchange="this.form.submit()" class="w-20 text-center appearance-none text-xs py-2 pr-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] bg-white">
                        @foreach([10, 25, 50, 100] as $count)
                            <option value="{{ $count }}" {{ (string)request('perPage') === (string)$count ? 'selected' : '' }}>
                                {{ $count }}
                            </option>
                        @endforeach
                        <option value="all" {{ request('perPage') === 'all' ? 'selected' : '' }}>Semua</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-gray-500 ml-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4M16 15l-4 4-4-4" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Tanggal --}}
            <div>
                <label for="date_range" class="block text-xs mb-1 text-gray-700">Tanggal Dokumen</label>
                <input type="text" name="date_range" id="date_range" value="{{ request('date_range') }}" placeholder="yyyy-mm-dd - yyyy-mm-dd"
                    class="w-64 text-xs px-4 py-2 border border-gray-300 rounded-md focus:ring-[#0F6EAC] focus:outline-none">
            </div>
        </div>

        {{-- Search + Aksi --}}
        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto items-end">
            <div class="relative w-full sm:w-64">
                <label class="sr-only" for="search">Cari</label>
                <input type="text" name="search" id="search" placeholder="Cari Dokumen"
                    value="{{ request('search') }}"
                    class="text-sm w-full p-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] transition">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
            </div>
            <button type="submit"
                class="mr-2 text-sm px-4 py-2 border border-[#0F6EAC] text-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC]  hover:text-white transition">
                Cari
            </button>
            <a href="{{ route('kegiatan.export.arsip', request()->all()) }}" class="text-sm px-4 py-2 border border-green-600 text-green-600 rounded-lg hover:bg-green-600 hover:text-white transition btn btn-success">
                Cetak
            </a>

        </div>
    </form>

    <div class="overflow-x-auto rounded border border-gray-200 shadow-sm">
        <table class="min-w-full table-auto text-sm font-sans">
            <thead class="bg-gray-100 text-center font-medium text-gray-700">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Nomor</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Ketua</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($arsip as $item)
                    <tr class="text-center border-b hover:bg-[#E6F2FA]">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $item->nomor_kegiatan }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d-m-Y') }}</td>
                        <td class="px-4 py-2">{{ $item->nama_kegiatan }}</td>
                        <td class="px-4 py-2">{{ $item->ketua_kegiatan }}</td>
                        <td class="px-4 py-2">
                            <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('kegiatan.show', $item->id) }}" class="text-green-600" title="Detail">
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 8.07031C7.58579 8.07031 7.25 8.4061 7.25 8.82031C7.25 9.23453 7.58579 9.57031 8 9.57031H11C11.4142 9.57031 11.75 9.23453 11.75 8.82031C11.75 8.4061 11.4142 8.07031 11 8.07031H8Z" fill="#0F6EAC"/>
                                    <path d="M8 12.0703C7.58579 12.0703 7.25 12.4061 7.25 12.8203C7.25 13.2345 7.58579 13.5703 8 13.5703H16C16.4142 13.5703 16.75 13.2345 16.75 12.8203C16.75 12.4061 16.4142 12.0703 16 12.0703H8Z" fill="#0F6EAC"/>
                                    <path d="M8 16.0703C7.58579 16.0703 7.25 16.4061 7.25 16.8203C7.25 17.2345 7.58579 17.5703 8 17.5703H11C11.4142 17.5703 11.75 17.2345 11.75 16.8203C11.75 16.4061 11.4142 16.0703 11 16.0703H8Z" fill="#0F6EAC"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M15.0257 2.09968C14.1685 2.07031 13.1711 2.07031 12.0111 2.07031H11.9548C10.1182 2.0703 8.67861 2.0703 7.53648 2.19404C6.37094 2.32032 5.42656 2.58264 4.62024 3.16847C4.13209 3.52312 3.70281 3.9524 3.34815 4.44055C2.76232 5.24687 2.50001 6.19125 2.37373 7.35679C2.24999 8.49892 2.24999 9.93853 2.25 11.7751V13.8656C2.24999 15.7021 2.24999 17.1417 2.37373 18.2838C2.50001 19.4494 2.76232 20.3938 3.34815 21.2001C3.70281 21.6882 4.13209 22.1175 4.62024 22.4722C5.42656 23.058 6.37094 23.3203 7.53648 23.4466C8.67859 23.5703 10.1182 23.5703 11.9547 23.5703H12.0453C13.8818 23.5703 15.3214 23.5703 16.4635 23.4466C17.6291 23.3203 18.5734 23.058 19.3798 22.4722C19.8679 22.1175 20.2972 21.6882 20.6518 21.2001C21.2377 20.3938 21.5 19.4494 21.6263 18.2838C21.75 17.1417 21.75 15.7021 21.75 13.8657V11.8093C21.75 10.6492 21.75 9.65184 21.7206 8.79463C21.6564 6.92119 21.4537 5.54421 20.6518 4.44055C20.2972 3.9524 19.8679 3.52312 19.3798 3.16847C18.2761 2.36661 16.8991 2.16387 15.0257 2.09968ZM5.50191 4.38199C6.00992 4.0129 6.66013 3.79776 7.69804 3.68531C8.74999 3.57134 10.1084 3.57031 12 3.57031C12.8483 3.57031 13.5918 3.57036 14.2518 3.58113C14.2562 4.05578 14.271 4.40521 14.3208 4.71981C14.7105 7.18019 16.6401 9.10983 19.1005 9.49952C19.4151 9.54935 19.7645 9.56412 20.2392 9.56849C20.25 10.2285 20.25 10.972 20.25 11.8203V13.8203C20.25 15.7119 20.249 17.0703 20.135 18.1223C20.0225 19.1602 19.8074 19.8104 19.4383 20.3184C19.1762 20.6792 18.8589 20.9965 18.4981 21.2586C17.9901 21.6277 17.3399 21.8429 16.302 21.9553C15.25 22.0693 13.8916 22.0703 12 22.0703C10.1084 22.0703 8.74999 22.0693 7.69804 21.9553C6.66013 21.8429 6.00992 21.6277 5.50191 21.2586C5.14111 20.9965 4.82382 20.6792 4.56168 20.3184C4.19259 19.8104 3.97745 19.1602 3.865 18.1223C3.75103 17.0703 3.75 15.7119 3.75 13.8203V11.8203C3.75 9.92874 3.75103 8.57031 3.865 7.51836C3.97745 6.48045 4.19259 5.83023 4.56168 5.32223C4.82382 4.96142 5.14111 4.64413 5.50191 4.38199ZM15.8023 4.48516C15.7699 4.28013 15.7575 4.0427 15.7528 3.63776C17.1131 3.73153 17.8986 3.94646 18.4981 4.38199C18.8589 4.64413 19.1762 4.96142 19.4383 5.32223C19.8738 5.92168 20.0888 6.70719 20.1826 8.06753C19.7776 8.06285 19.5402 8.05046 19.3352 8.01799C17.5166 7.72996 16.0904 6.3037 15.8023 4.48516Z" fill="#0F6EAC"/>
                                </svg>
                            </a>
                            <form action="{{ route('kegiatan.kembalikan', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Kembalikan kegiatan ini ke daftar aktif?')">
                               @csrf
                                @method('PATCH')
                                <button type="submit" title="Pulihkan" class="text-blue-600 ml-2">
                                    <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.22796 5.53269C8.52216 5.24111 8.52427 4.76624 8.23269 4.47204C7.94111 4.17784 7.46624 4.17573 7.17204 4.46731L5.7309 5.89565C5.19472 6.42704 4.74754 6.87022 4.42869 7.26724C4.09427 7.68366 3.83989 8.12131 3.77193 8.6545C3.75731 8.76921 3.75 8.8846 3.75 9C3.75 9.1154 3.75731 9.23079 3.77193 9.34549C3.83989 9.87869 4.09427 10.3163 4.42869 10.7328C4.74753 11.1298 5.19472 11.573 5.73089 12.1043L7.17204 13.5327C7.46624 13.8243 7.94111 13.8222 8.23269 13.528C8.52427 13.2338 8.52216 12.7589 8.22796 12.4673L6.81758 11.0695C6.24268 10.4997 5.85733 10.1161 5.59823 9.79351C5.58635 9.77872 5.57487 9.76422 5.56379 9.75H14.5C16.8473 9.75 18.75 11.6528 18.75 14C18.75 16.3472 16.8473 18.25 14.5 18.25H6.50005C6.08584 18.25 5.75005 18.5858 5.75005 19C5.75005 19.4142 6.08584 19.75 6.50005 19.75H14.5C17.6757 19.75 20.25 17.1756 20.25 14C20.25 10.8244 17.6757 8.25 14.5 8.25H5.56379C5.57487 8.23579 5.58635 8.22128 5.59823 8.20649C5.85733 7.88386 6.24268 7.50033 6.81758 6.93054L8.22796 5.53269Z" fill="#FF5335"/>
                                    </svg>
                                </button>
                            </form>
                            <div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada arsip inaktif.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- Pagination --}}
    <div class="flex flex-col md:flex-row justify-between items-center mt-6 text-xs text-gray-600">
        <div>
            Menampilkan <strong>{{ $arsip->firstItem() }}</strong> - <strong>{{ $arsip->lastItem() }}</strong> dari total <strong>{{ $arsip->total() }}</strong> arsip
        </div>
        <div class="flex items-center space-x-2 mt-2 md:mt-0">
            @if (!$arsip->onFirstPage())
                <a href="{{ $arsip->previousPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC] hover:text-white">Sebelumnya</a>
            @endif
            <span class="px-3 py-1 border border-[#0F6EAC] bg-[#0F6EAC] text-white rounded font-semibold">
                {{ $arsip->currentPage() }}
            </span>
            @if ($arsip->hasMorePages())
                <a href="{{ $arsip->nextPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC] hover:text-white">Berikutnya</a>
            @endif
        </div>
    </div>
</div>
{{-- Daterangepicker --}}
<script type="text/javascript">
    $(function () {
        $('#date_range').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD',
                cancelLabel: 'Reset'
            },
            autoUpdateInput: false
        });

        $('#date_range').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
        });

        $('#date_range').on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
        });
    });
</script>
@endsection
