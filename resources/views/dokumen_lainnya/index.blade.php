@extends('layouts.app')
@section('title', 'Dokumen Lainnya')
@section('title-page', 'Dokumen Lainnya')
@section('content')
@include('components.navigation_dl')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">

    <h2 class="text-xl font-bold mb-2">Daftar Dokumen Lainnya</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    @php
        $user = Auth::user();
        function sortIcon($column, $sortBy, $sortDirection) {
            if ($column === $sortBy) {
                return $sortDirection === 'asc' 
                    ? '↑↓' : '↓↑';
                }
            // Default icon, gray and static
            return '↑↓' ;
        }

        function sortUrl($column, $sortBy, $sortDirection) {
            $direction = 'asc';
            if ($column === $sortBy && $sortDirection === 'asc') {
                $direction = 'desc';
            }
            return request()->fullUrlWithQuery(['sortBy' => $column, 'sortDirection' => $direction, 'page' => 1]);
        }
    @endphp

    <form method="GET" action="{{ url('/dokumen_lainnya') }}" class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-5">
        {{-- KIRI: Tampilkan [jumlah] data dan Rentang Tanggal --}}
        <div class="flex flex-col sm:flex-row sm:items-end gap-3">
            <!-- Tampilkan Jumlah Data -->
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

            <!-- Input Rentang Tanggal -->
            <div>
                <label for="date_range" class="block text-xs text-gray-700 mb-1">Tanggal Dokumen</label>
                <input type="text" name="date_range" id="date_range" value="{{ request('date_range') }}"
                    placeholder="dd/mm/yyyy - dd/mm/yyyy"
                    class="border border-gray-300 rounded-md text-xs py-2 px-4 w-64 focus:outline-none focus:ring-2 focus:ring-[#0F6EAC]">
            </div>
        </div>

        {{-- KANAN: Search + Tambah --}}
        <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto items-end sm:items-center">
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
                class="text-sm px-4 py-2 border border-[#0F6EAC] text-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC]  hover:text-white transition">
                Cari
            </button>

            <a href="{{ url('/dokumen_lainnya/create') }}"
                class="text-sm px-4 py-2 border-[#0F6EAC] rounded-lg bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200 whitespace-nowrap">
                Tambah +
            </a>
            <a href="{{ route('dokumen-lainnya.export-excel') }}" 
                class="text-sm px-4 py-2 border border-green-600 text-green-600 rounded-lg hover:bg-green-600 hover:text-white transition btn btn-success">
                Cetak</a>





        </div>
        
    </form>

     <!-- Tabel Arsip Surat -->
    <div class="overflow-x-auto rounded-md border border-gray-200 shadow-sm">
        <table class="min-w-full table-auto font-sans text-sm">
            <thead>
                <tr class="bg-gray-100 font-medium text-gray-700 text-center select-none">
                    <th class="px-4 py-2">No.</th>
                    <th class="px-4 py-2 cursor-pointer"
                        onclick="window.location='{{ sortUrl('nomor_dokumen', $sortBy, $sortDirection) }}'">
                        Nomor Dokumen {!! sortIcon('nomor_dokumen', $sortBy, $sortDirection) !!}
                    </th>
                    <th class="px-4 py-2 cursor-pointer"
                        onclick="window.location='{{ sortUrl('nama_dokumen', $sortBy, $sortDirection) }}'">
                        Nama Dokumen {!! sortIcon('nama_dokumen', $sortBy, $sortDirection) !!}
                    </th>
                    <th class="px-4 py-2 cursor-pointer"
                        onclick="window.location='{{ sortUrl('tanggal_dokumen', $sortBy, $sortDirection) }}'">
                        Tanggal Dokumen {!! sortIcon('tanggal_dokumen', $sortBy, $sortDirection) !!}
                    </th>
                    @if(in_array($user->role, ['Admin', 'Arsiparis']))
                        <th class="px-4 py-2 cursor-pointer"
                            onclick="window.location='{{ sortUrl('user_id', $sortBy, $sortDirection) }}'">
                            Penggunggah {!! sortIcon('user_id', $sortBy, $sortDirection) !!}
                        </th>
                    @endif
                        <th class="px-4 py-2">E-Doc</th>
                        <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumen as $index => $item)
                    <tr class="bg-white hover:bg-[#E6F2FA] border-b border-gray-200 text-center transition-colors duration-200">
                        <td class="px-3 py-2 text-sm">{{ $index + 1 }}</td>
                        <td class="px-3 py-2 text-sm">{{ $item->nomor_dokumen }}</td>
                        <td class="px-3 py-2 text-sm">{{ $item->nama_dokumen }}</td>
                        <td class="px-3 py-2 text-sm">{{ \Carbon\Carbon::parse($item->tanggal_dokumen)->format('d-m-Y') }}</td>
                        @if(in_array($user->role, ['Admin', 'Arsiparis']))
                            <td class="px-3 py-2 text-sm">{{ $item->user->name ?? '-'  }}</td>
                        @endif
                        <!-- Kolom E-Doc -->
                        <td class="px-3 py-2">
                            <a href="{{ route('dokumen_lainnya.show', $item->id) }}" class="flex items-center justify-center text-customBlue hover:text-blue-800 text-xl" title="Lihat E-Doc">
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 8.07031C7.58579 8.07031 7.25 8.4061 7.25 8.82031C7.25 9.23453 7.58579 9.57031 8 9.57031H11C11.4142 9.57031 11.75 9.23453 11.75 8.82031C11.75 8.4061 11.4142 8.07031 11 8.07031H8Z" fill="#0F6EAC"/>
                                    <path d="M8 12.0703C7.58579 12.0703 7.25 12.4061 7.25 12.8203C7.25 13.2345 7.58579 13.5703 8 13.5703H16C16.4142 13.5703 16.75 13.2345 16.75 12.8203C16.75 12.4061 16.4142 12.0703 16 12.0703H8Z" fill="#0F6EAC"/>
                                    <path d="M8 16.0703C7.58579 16.0703 7.25 16.4061 7.25 16.8203C7.25 17.2345 7.58579 17.5703 8 17.5703H11C11.4142 17.5703 11.75 17.2345 11.75 16.8203C11.75 16.4061 11.4142 16.0703 11 16.0703H8Z" fill="#0F6EAC"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M15.0257 2.09968C14.1685 2.07031 13.1711 2.07031 12.0111 2.07031H11.9548C10.1182 2.0703 8.67861 2.0703 7.53648 2.19404C6.37094 2.32032 5.42656 2.58264 4.62024 3.16847C4.13209 3.52312 3.70281 3.9524 3.34815 4.44055C2.76232 5.24687 2.50001 6.19125 2.37373 7.35679C2.24999 8.49892 2.24999 9.93853 2.25 11.7751V13.8656C2.24999 15.7021 2.24999 17.1417 2.37373 18.2838C2.50001 19.4494 2.76232 20.3938 3.34815 21.2001C3.70281 21.6882 4.13209 22.1175 4.62024 22.4722C5.42656 23.058 6.37094 23.3203 7.53648 23.4466C8.67859 23.5703 10.1182 23.5703 11.9547 23.5703H12.0453C13.8818 23.5703 15.3214 23.5703 16.4635 23.4466C17.6291 23.3203 18.5734 23.058 19.3798 22.4722C19.8679 22.1175 20.2972 21.6882 20.6518 21.2001C21.2377 20.3938 21.5 19.4494 21.6263 18.2838C21.75 17.1417 21.75 15.7021 21.75 13.8657V11.8093C21.75 10.6492 21.75 9.65184 21.7206 8.79463C21.6564 6.92119 21.4537 5.54421 20.6518 4.44055C20.2972 3.9524 19.8679 3.52312 19.3798 3.16847C18.2761 2.36661 16.8991 2.16387 15.0257 2.09968ZM5.50191 4.38199C6.00992 4.0129 6.66013 3.79776 7.69804 3.68531C8.74999 3.57134 10.1084 3.57031 12 3.57031C12.8483 3.57031 13.5918 3.57036 14.2518 3.58113C14.2562 4.05578 14.271 4.40521 14.3208 4.71981C14.7105 7.18019 16.6401 9.10983 19.1005 9.49952C19.4151 9.54935 19.7645 9.56412 20.2392 9.56849C20.25 10.2285 20.25 10.972 20.25 11.8203V13.8203C20.25 15.7119 20.249 17.0703 20.135 18.1223C20.0225 19.1602 19.8074 19.8104 19.4383 20.3184C19.1762 20.6792 18.8589 20.9965 18.4981 21.2586C17.9901 21.6277 17.3399 21.8429 16.302 21.9553C15.25 22.0693 13.8916 22.0703 12 22.0703C10.1084 22.0703 8.74999 22.0693 7.69804 21.9553C6.66013 21.8429 6.00992 21.6277 5.50191 21.2586C5.14111 20.9965 4.82382 20.6792 4.56168 20.3184C4.19259 19.8104 3.97745 19.1602 3.865 18.1223C3.75103 17.0703 3.75 15.7119 3.75 13.8203V11.8203C3.75 9.92874 3.75103 8.57031 3.865 7.51836C3.97745 6.48045 4.19259 5.83023 4.56168 5.32223C4.82382 4.96142 5.14111 4.64413 5.50191 4.38199ZM15.8023 4.48516C15.7699 4.28013 15.7575 4.0427 15.7528 3.63776C17.1131 3.73153 17.8986 3.94646 18.4981 4.38199C18.8589 4.64413 19.1762 4.96142 19.4383 5.32223C19.8738 5.92168 20.0888 6.70719 20.1826 8.06753C19.7776 8.06285 19.5402 8.05046 19.3352 8.01799C17.5166 7.72996 16.0904 6.3037 15.8023 4.48516Z" fill="#0F6EAC"/>
                                </svg>
                            </a>
                        </td>
                            <!-- Kolom Aksi -->
                            <td class="px-3 py-2">
                                <div class="flex justify-center gap-4">
                                    <a href="{{ route('dokumen_lainnya.edit', $item->id) }}" class="flex items-center justify-center text-black hover:text-black text-xl" title="Edit">
                                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7276 2.06836C16.0835 2.06836 15.5514 2.33786 15.0478 2.72209C14.5707 3.08612 14.0409 3.61591 13.4056 4.25125L7.92473 9.7321C7.50384 10.1523 7.17105 10.4845 6.96696 10.9092C6.76286 11.3338 6.71131 11.8013 6.64612 12.3924L6.62843 12.5522C6.50649 13.6493 6.40597 14.5537 6.42898 15.2661C6.45304 16.0111 6.61405 16.6936 7.14744 17.227C7.68084 17.7604 8.36328 17.9214 9.10833 17.9454C9.82071 17.9684 10.7251 17.8679 11.8222 17.746L11.9821 17.7283C12.5732 17.6631 13.0406 17.6116 13.4652 17.4075C13.8899 17.2034 14.2221 16.8706 14.6423 16.4497L20.1231 10.9688C20.7585 10.3335 21.2883 9.80372 21.6523 9.32659C22.0366 8.82299 22.3061 8.29092 22.3061 7.64679C22.3061 7.00266 22.0366 6.47058 21.6523 5.96698C21.2883 5.48986 20.7585 4.9601 20.1232 4.3248L20.0497 4.25129C19.4143 3.61593 18.8846 3.08613 18.4074 2.72209C17.9038 2.33786 17.3718 2.06836 16.7276 2.06836ZM19.5548 9.41327L14.9611 4.81964C15.3668 4.41998 15.6805 4.12608 15.9577 3.91463C16.3279 3.63219 16.5433 3.56836 16.7276 3.56836C16.9119 3.56836 17.1274 3.63219 17.4976 3.91463C17.8851 4.21026 18.3441 4.66703 19.0257 5.34869C19.7074 6.03035 20.1642 6.48937 20.4598 6.87685C20.7422 7.24702 20.8061 7.46249 20.8061 7.64679C20.8061 7.83108 20.7422 8.04655 20.4598 8.41672C20.2483 8.69387 19.9544 9.00763 19.5548 9.41327ZM13.8992 5.87902L18.4954 10.4752L13.6539 15.3167C13.1265 15.8441 12.9807 15.9761 12.8155 16.0555C12.6502 16.1349 12.4561 16.1663 11.7147 16.2487C10.5448 16.3787 9.74843 16.4653 9.15674 16.4462C8.58517 16.4278 8.35441 16.3126 8.2081 16.1663C8.06179 16.02 7.94665 15.7893 7.9282 15.2177C7.90909 14.626 7.99571 13.8297 8.12571 12.6597C8.20808 11.9183 8.23947 11.7242 8.31891 11.559C8.39835 11.3937 8.53029 11.2479 9.05773 10.7205L13.8992 5.87902Z" fill="#69C429"/>
                                            <path d="M9.00899 4.74682C9.42317 4.74186 9.75491 4.40207 9.74995 3.98789C9.74498 3.5737 9.40519 3.24197 8.99101 3.24693C6.56449 3.27602 4.89894 3.40879 3.62024 4.33782C3.13209 4.69248 2.70281 5.12176 2.34815 5.60991C1.76232 6.41623 1.50001 7.36061 1.37373 8.52615C1.24999 9.66828 1.24999 11.1079 1.25 12.9444V13.0349C1.24999 14.8715 1.24999 16.3111 1.37373 17.4532C1.50001 18.6187 1.76232 19.5631 2.34815 20.3694C2.70281 20.8576 3.13209 21.2869 3.62024 21.6415C4.42656 22.2273 5.37094 22.4897 6.53648 22.6159C7.67859 22.7397 9.11817 22.7397 10.9547 22.7397H11.0453C12.8818 22.7397 14.3214 22.7397 15.4635 22.6159C16.6291 22.4897 17.5734 22.2273 18.3798 21.6415C18.8679 21.2869 19.2972 20.8576 19.6518 20.3694C20.5809 19.0907 20.7137 17.4252 20.7427 14.9987C20.7477 14.5845 20.416 14.2447 20.0018 14.2397C19.5876 14.2348 19.2478 14.5665 19.2428 14.9807C19.2129 17.4815 19.0445 18.6534 18.4383 19.4878C18.1762 19.8486 17.8589 20.1659 17.4981 20.428C16.9901 20.7971 16.3399 21.0122 15.302 21.1247C14.25 21.2386 12.8916 21.2397 11 21.2397C9.10843 21.2397 7.74999 21.2386 6.69804 21.1247C5.66013 21.0122 5.00992 20.7971 4.50191 20.428C4.14111 20.1659 3.82382 19.8486 3.56168 19.4878C3.19259 18.9798 2.97745 18.3295 2.865 17.2916C2.75103 16.2397 2.75 14.8812 2.75 12.9897C2.75 11.0981 2.75103 9.73966 2.865 8.68772C2.97745 7.6498 3.19259 6.99959 3.56168 6.49158C3.82382 6.13078 4.14111 5.81349 4.50191 5.55135C5.33627 4.94515 6.50819 4.7768 9.00899 4.74682Z" fill="#69C429"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('dokumen_lainnya.destroy', $item->id) }}" method="POST" onsubmit="return confirmDelete()" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex items-center justify-center text-red-600 hover:text-red-800 text-xl" title="Hapus">
                                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2.06836C9.37665 2.06836 7.25 4.19501 7.25 6.81836V7.06836H4C3.58579 7.06836 3.25 7.40415 3.25 7.81836C3.25 8.23257 3.58579 8.56836 4 8.56836H20C20.4142 8.56836 20.75 8.23257 20.75 7.81836C20.75 7.40415 20.4142 7.06836 20 7.06836H16.75V6.81836C16.75 4.19501 14.6234 2.06836 12 2.06836ZM12 3.56836C13.7949 3.56836 15.25 5.02343 15.25 6.81836V7.06836H8.75V6.81836C8.75 5.02343 10.2051 3.56836 12 3.56836Z" fill="#FF5335"/>
                                                <path d="M5.74664 9.74742C5.70746 9.33506 5.34142 9.03254 4.92906 9.07172C4.5167 9.1109 4.21418 9.47694 4.25336 9.8893C4.34783 10.8836 4.51833 12.1087 4.73748 13.6834L5.01903 15.7065C5.28819 17.6412 5.44085 18.7385 5.77109 19.6373C6.3857 21.3102 7.48205 22.6512 8.89206 23.2462C9.65773 23.5693 10.5335 23.5689 11.8373 23.5684H12.1627C13.4665 23.5689 14.3423 23.5693 15.1079 23.2462C16.5179 22.6512 17.6143 21.3102 18.2289 19.6373C18.5592 18.7385 18.7118 17.6412 18.981 15.7065L19.2625 13.6834C19.4817 12.1087 19.6522 10.8836 19.7466 9.8893C19.7858 9.47694 19.4833 9.1109 19.0709 9.07172C18.6586 9.03254 18.2925 9.33506 18.2534 9.74742C18.1623 10.7054 17.9965 11.8984 17.7744 13.4945L17.512 15.3795C17.2215 17.4671 17.0884 18.3919 16.8209 19.12C16.305 20.5242 15.4472 21.4749 14.5248 21.8642C14.0746 22.0542 13.5292 22.0684 12 22.0684C10.4708 22.0684 9.92544 22.0542 9.47524 21.8642C8.55279 21.4749 7.69496 20.5242 7.17907 19.12C6.91156 18.3919 6.77851 17.4671 6.48798 15.3795L6.22564 13.4945C6.00352 11.8984 5.83766 10.7054 5.74664 9.74742Z" fill="#FF5335"/>
                                                <path d="M10.75 10.8184C10.75 10.4041 10.4142 10.0684 10 10.0684C9.58579 10.0684 9.25 10.4041 9.25 10.8184V18.8184C9.25 19.2326 9.58579 19.5684 10 19.5684C10.4142 19.5684 10.75 19.2326 10.75 18.8184V10.8184Z" fill="#FF5335"/>
                                                <path d="M14.75 10.8184C14.75 10.4041 14.4142 10.0684 14 10.0684C13.5858 10.0684 13.25 10.4041 13.25 10.8184V18.8184C13.25 19.2326 13.5858 19.5684 14 19.5684C14.4142 19.5684 14.75 19.2326 14.75 18.8184V10.8184Z" fill="#FF5335"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-gray-500 py-6">Tidak ada dokumen surat ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>    
    </div>
    {{-- PAGINATION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mt-6 px-2 text-xs text-gray-600 select-none">
        <div class="mb-2 md:mb-0">
            Menampilkan <strong>{{ $dokumen->firstItem() }}</strong> - <strong>{{ $dokumen->lastItem() }}</strong> dari total <strong>{{ $dokumen->total() }}</strong> dokumen
        </div>
        <div class="flex items-center space-x-2">
            @if (!$dokumen->onFirstPage())
                <a href="{{ $dokumen->previousPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC]  hover:text-white transition">Sebelumnya</a>
            @endif
            <span class="px-3 py-1 border border-[#0F6EAC] rounded bg-[#0F6EAC] text-white font-semibold">
                {{ $dokumen->currentPage() }}
            </span>
            @if ($dokumen->hasMorePages())
                <a href="{{ $dokumen->nextPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] rounded bg-[#0F6EAC] text-white hover:bg-[#0c5b90] hover:text-white transition duration-200">Berikutnya</a>
            @endif
        </div>
    </div>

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
<script>
    function confirmDelete() {
        return confirm("Apakah Anda yakin ingin menghapus file ini?");
    }
</script>
@endsection