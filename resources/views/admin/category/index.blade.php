@extends('layouts.app')

@section('title', 'Kategori')
@section('title-page', 'Kategori')

@section('content')
@include('components.navigation_kt')

@if (session('success'))
    <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
        {{ session('error') }}
    </div>
@endif

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Daftar Kategori Dokumen Surat</h2>
    <hr class="mt-2 border-gray-300 mb-7">

    @php
        function sortIcon($column, $sortBy, $sortDirection) {
            if ($column === $sortBy) {
                return $sortDirection === 'asc' ? '↑↓' : '↓↑';
            }
            return '↑↓';
        }

        function sortUrl($column, $sortBy, $sortDirection) {
            $direction = ($column === $sortBy && $sortDirection === 'asc') ? 'desc' : 'asc';
            return request()->fullUrlWithQuery(['sortBy' => $column, 'sortDirection' => $direction, 'page' => 1]);
        }
    @endphp

    <form action="{{ route('categories.index') }}" method="GET" class="flex flex-col sm:flex-row justify-between gap-4 mb-4">       
        <div class="flex items-center space-x-2">
            <span class="text-xs text-gray-700">Tampilkan</span>
            <div class="relative">
                <select name="perPage" id="perPage" onchange="this.form.submit()" class="w-20 text-center appearance-none text-xs py-2 pr-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] bg-white">
                    @foreach([10, 25, 50, 100] as $count)
                        <option value="{{ $count }}" {{ (string)request('perPage') === (string)$count ? 'selected' : '' }}>{{ $count }}</option>
                    @endforeach
                    <option value="all" {{ request('perPage') === 'all' ? 'selected' : '' }}>Semua</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-gray-500 ml-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4M16 15l-4 4-4-4" />
                    </svg>
                </div>
            </div>
            <span class="text-xs text-gray-700">data</span>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto items-end sm:items-center">
            <div class="relative w-full sm:w-64">
                <input type="text" name="search" id="search" placeholder="Cari Kategori"
                    value="{{ request('search') }}"
                    class="text-sm w-full p-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F6EAC] transition">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
            </div>
            <button type="submit" class="text-sm px-4 py-2 border border-[#0F6EAC] text-[#0F6EAC] rounded-lg hover:bg-[#0F6EAC] hover:text-white transition">
                Cari
            </button>

            <a href="{{ route('categories.create') }}"
                class="text-sm px-4 py-2 border-[#0F6EAC] rounded-lg bg-[#0F6EAC] text-white hover:bg-[#0c5b90] transition duration-200 whitespace-nowrap">
                + Tambah Kategori
            </a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-md border border-gray-200 shadow-sm">
        <table class="min-w-full table-auto font-sans text-sm">
            <thead>
                <tr class="bg-gray-100 font-medium text-gray-700 text-center select-none">
                    <th class="px-4 py-3">No.</th>
                    <th class="px-4 py-3 cursor-pointer" onclick="window.location='{{ sortUrl('nama_kategori', $sortBy, $sortDirection) }}'">
                        Daftar Kategori {!! sortIcon('nama_kategori', $sortBy, $sortDirection) !!}
                    </th>
                    <th class="px-4 py-3 cursor-pointer" onclick="window.location='{{ sortUrl('parent_id', $sortBy, $sortDirection) }}'">
                        Sub Kategori {!! sortIcon('parent_id', $sortBy, $sortDirection) !!}
                    </th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories->where('parent_id', null) as $parent)
                    <tr class="bg-white hover:bg-gray-50 border-b">
                        <td class="px-4 py-2 text-center align-middle">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 font-semibold text-center align-middle">{{ $parent->nama_kategori }}</td>
                        <td class="px-4 py-2 align-middle">
                            @php $subs = $categories->where('parent_id', $parent->id); @endphp
                            @if ($subs->isNotEmpty())
                                <ul class="space-y-2">
                                    @foreach ($subs as $sub)
                                        <li class="flex justify-between items-center border border-gray-200 rounded-md px-3 py-2 hover:bg-gray-100">
                                            <span class="text-gray-800">{{ $sub->nama_kategori }}</span>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('categories.edit', $sub->id) }}" class="flex items-center justify-center text-blue-600 hover:text-blue-800 text-xs">
                                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7276 1.75C16.0835 1.75 15.5514 2.0195 15.0478 2.40373C14.5707 2.76776 14.0409 3.29756 13.4056 3.9329L7.92473 9.41374C7.50384 9.83393 7.17105 10.1662 6.96696 10.5908C6.76286 11.0155 6.71131 11.4829 6.64612 12.074L6.62843 12.2338C6.50649 13.331 6.40597 14.2353 6.42898 14.9477C6.45304 15.6928 6.61405 16.3752 7.14744 16.9086C7.68084 17.442 8.36328 17.603 9.10833 17.6271C9.82071 17.6501 10.7251 17.5496 11.8222 17.4276L11.9821 17.4099C12.5732 17.3447 13.0406 17.2932 13.4652 17.0891C13.8899 16.885 14.2221 16.5522 14.6423 16.1313L20.1231 10.6504C20.7585 10.0151 21.2883 9.48536 21.6523 9.00824C22.0366 8.50463 22.3061 7.97256 22.3061 7.32843C22.3061 6.6843 22.0366 6.15222 21.6523 5.64862C21.2883 5.1715 20.7585 4.64174 20.1232 4.00644L20.0497 3.93293C19.4143 3.29757 18.8846 2.76777 18.4074 2.40373C17.9038 2.0195 17.3718 1.75 16.7276 1.75ZM19.5548 9.09491L14.9611 4.50128C15.3668 4.10162 15.6805 3.80772 15.9577 3.59627C16.3279 3.31383 16.5433 3.25 16.7276 3.25C16.9119 3.25 17.1274 3.31383 17.4976 3.59627C17.8851 3.8919 18.3441 4.34867 19.0257 5.03033C19.7074 5.71199 20.1642 6.17101 20.4598 6.55849C20.7422 6.92866 20.8061 7.14413 20.8061 7.32843C20.8061 7.51272 20.7422 7.72819 20.4598 8.09836C20.2483 8.37551 19.9544 8.68927 19.5548 9.09491ZM13.8992 5.56066L18.4954 10.1569L13.6539 14.9983C13.1265 15.5258 12.9807 15.6577 12.8155 15.7372C12.6502 15.8166 12.4561 15.848 11.7147 15.9303C10.5448 16.0603 9.74843 16.147 9.15674 16.1279C8.58517 16.1094 8.35441 15.9943 8.2081 15.848C8.06179 15.7016 7.94665 15.4709 7.9282 14.8993C7.90909 14.3076 7.99571 13.5113 8.12571 12.3413C8.20808 11.6 8.23947 11.4059 8.31891 11.2406C8.39835 11.0753 8.53029 10.9296 9.05773 10.4021L13.8992 5.56066Z" fill="#0F6EAC"/>
                                                        <path d="M9.00899 4.42846C9.42317 4.4235 9.75491 4.08371 9.74995 3.66953C9.74498 3.25534 9.40519 2.92361 8.99101 2.92857C6.56449 2.95766 4.89894 3.09043 3.62024 4.01946C3.13209 4.37412 2.70281 4.8034 2.34815 5.29155C1.76232 6.09787 1.50001 7.04225 1.37373 8.20779C1.24999 9.34992 1.24999 10.7895 1.25 12.6261V12.7166C1.24999 14.5531 1.24999 15.9927 1.37373 17.1348C1.50001 18.3004 1.76232 19.2448 2.34815 20.0511C2.70281 20.5392 3.13209 20.9685 3.62024 21.3232C4.42656 21.909 5.37094 22.1713 6.53648 22.2976C7.67859 22.4213 9.11817 22.4213 10.9547 22.4213H11.0453C12.8818 22.4213 14.3214 22.4213 15.4635 22.2976C16.6291 22.1713 17.5734 21.909 18.3798 21.3232C18.8679 20.9685 19.2972 20.5392 19.6518 20.0511C20.5809 18.7724 20.7137 17.1068 20.7427 14.6803C20.7477 14.2661 20.416 13.9263 20.0018 13.9214C19.5876 13.9164 19.2478 14.2481 19.2428 14.6623C19.2129 17.1631 19.0445 18.335 18.4383 19.1694C18.1762 19.5302 17.8589 19.8475 17.4981 20.1096C16.9901 20.4787 16.3399 20.6939 15.302 20.8063C14.25 20.9203 12.8916 20.9213 11 20.9213C9.10843 20.9213 7.74999 20.9203 6.69804 20.8063C5.66013 20.6939 5.00992 20.4787 4.50191 20.1096C4.14111 19.8475 3.82382 19.5302 3.56168 19.1694C3.19259 18.6614 2.97745 18.0112 2.865 16.9733C2.75103 15.9213 2.75 14.5629 2.75 12.6713C2.75 10.7797 2.75103 9.4213 2.865 8.36936C2.97745 7.33144 3.19259 6.68123 3.56168 6.17322C3.82382 5.81242 4.14111 5.49513 4.50191 5.23299C5.33627 4.6268 6.50819 4.45844 9.00899 4.42846Z" fill="#0F6EAC"/>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('categories.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus subkategori ini?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="flex items-center justify-center text-red-600 hover:text-red-800 text-xs">
                                                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2.06836C9.37665 2.06836 7.25 4.19501 7.25 6.81836V7.06836H4C3.58579 7.06836 3.25 7.40415 3.25 7.81836C3.25 8.23257 3.58579 8.56836 4 8.56836H20C20.4142 8.56836 20.75 8.23257 20.75 7.81836C20.75 7.40415 20.4142 7.06836 20 7.06836H16.75V6.81836C16.75 4.19501 14.6234 2.06836 12 2.06836ZM12 3.56836C13.7949 3.56836 15.25 5.02343 15.25 6.81836V7.06836H8.75V6.81836C8.75 5.02343 10.2051 3.56836 12 3.56836Z" fill="#FF5335"/>
                                                            <path d="M5.74664 9.74742C5.70746 9.33506 5.34142 9.03254 4.92906 9.07172C4.5167 9.1109 4.21418 9.47694 4.25336 9.8893C4.34783 10.8836 4.51833 12.1087 4.73748 13.6834L5.01903 15.7065C5.28819 17.6412 5.44085 18.7385 5.77109 19.6373C6.3857 21.3102 7.48205 22.6512 8.89206 23.2462C9.65773 23.5693 10.5335 23.5689 11.8373 23.5684H12.1627C13.4665 23.5689 14.3423 23.5693 15.1079 23.2462C16.5179 22.6512 17.6143 21.3102 18.2289 19.6373C18.5592 18.7385 18.7118 17.6412 18.981 15.7065L19.2625 13.6834C19.4817 12.1087 19.6522 10.8836 19.7466 9.8893C19.7858 9.47694 19.4833 9.1109 19.0709 9.07172C18.6586 9.03254 18.2925 9.33506 18.2534 9.74742C18.1623 10.7054 17.9965 11.8984 17.7744 13.4945L17.512 15.3795C17.2215 17.4671 17.0884 18.3919 16.8209 19.12C16.305 20.5242 15.4472 21.4749 14.5248 21.8642C14.0746 22.0542 13.5292 22.0684 12 22.0684C10.4708 22.0684 9.92544 22.0542 9.47524 21.8642C8.55279 21.4749 7.69496 20.5242 7.17907 19.12C6.91156 18.3919 6.77851 17.4671 6.48798 15.3795L6.22564 13.4945C6.00352 11.8984 5.83766 10.7054 5.74664 9.74742Z" fill="#FF5335"/>
                                                            <path d="M10.75 10.8184C10.75 10.4041 10.4142 10.0684 10 10.0684C9.58579 10.0684 9.25 10.4041 9.25 10.8184V18.8184C9.25 19.2326 9.58579 19.5684 10 19.5684C10.4142 19.5684 10.75 19.2326 10.75 18.8184V10.8184Z" fill="#FF5335"/>
                                                            <path d="M14.75 10.8184C14.75 10.4041 14.4142 10.0684 14 10.0684C13.5858 10.0684 13.25 10.4041 13.25 10.8184V18.8184C13.25 19.2326 13.5858 19.5684 14 19.5684C14.4142 19.5684 14.75 19.2326 14.75 18.8184V10.8184Z" fill="#FF5335"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <div class="text-center text-gray-400 italic py-2">Tidak ada subkategori</div>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-center align-middle">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('categories.edit', $parent->id) }}" class="flex items-center justify-center text-blue-600 hover:text-blue-800 text-sm">
                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7276 1.75C16.0835 1.75 15.5514 2.0195 15.0478 2.40373C14.5707 2.76776 14.0409 3.29756 13.4056 3.9329L7.92473 9.41374C7.50384 9.83393 7.17105 10.1662 6.96696 10.5908C6.76286 11.0155 6.71131 11.4829 6.64612 12.074L6.62843 12.2338C6.50649 13.331 6.40597 14.2353 6.42898 14.9477C6.45304 15.6928 6.61405 16.3752 7.14744 16.9086C7.68084 17.442 8.36328 17.603 9.10833 17.6271C9.82071 17.6501 10.7251 17.5496 11.8222 17.4276L11.9821 17.4099C12.5732 17.3447 13.0406 17.2932 13.4652 17.0891C13.8899 16.885 14.2221 16.5522 14.6423 16.1313L20.1231 10.6504C20.7585 10.0151 21.2883 9.48536 21.6523 9.00824C22.0366 8.50463 22.3061 7.97256 22.3061 7.32843C22.3061 6.6843 22.0366 6.15222 21.6523 5.64862C21.2883 5.1715 20.7585 4.64174 20.1232 4.00644L20.0497 3.93293C19.4143 3.29757 18.8846 2.76777 18.4074 2.40373C17.9038 2.0195 17.3718 1.75 16.7276 1.75ZM19.5548 9.09491L14.9611 4.50128C15.3668 4.10162 15.6805 3.80772 15.9577 3.59627C16.3279 3.31383 16.5433 3.25 16.7276 3.25C16.9119 3.25 17.1274 3.31383 17.4976 3.59627C17.8851 3.8919 18.3441 4.34867 19.0257 5.03033C19.7074 5.71199 20.1642 6.17101 20.4598 6.55849C20.7422 6.92866 20.8061 7.14413 20.8061 7.32843C20.8061 7.51272 20.7422 7.72819 20.4598 8.09836C20.2483 8.37551 19.9544 8.68927 19.5548 9.09491ZM13.8992 5.56066L18.4954 10.1569L13.6539 14.9983C13.1265 15.5258 12.9807 15.6577 12.8155 15.7372C12.6502 15.8166 12.4561 15.848 11.7147 15.9303C10.5448 16.0603 9.74843 16.147 9.15674 16.1279C8.58517 16.1094 8.35441 15.9943 8.2081 15.848C8.06179 15.7016 7.94665 15.4709 7.9282 14.8993C7.90909 14.3076 7.99571 13.5113 8.12571 12.3413C8.20808 11.6 8.23947 11.4059 8.31891 11.2406C8.39835 11.0753 8.53029 10.9296 9.05773 10.4021L13.8992 5.56066Z" fill="#0F6EAC"/>
                                        <path d="M9.00899 4.42846C9.42317 4.4235 9.75491 4.08371 9.74995 3.66953C9.74498 3.25534 9.40519 2.92361 8.99101 2.92857C6.56449 2.95766 4.89894 3.09043 3.62024 4.01946C3.13209 4.37412 2.70281 4.8034 2.34815 5.29155C1.76232 6.09787 1.50001 7.04225 1.37373 8.20779C1.24999 9.34992 1.24999 10.7895 1.25 12.6261V12.7166C1.24999 14.5531 1.24999 15.9927 1.37373 17.1348C1.50001 18.3004 1.76232 19.2448 2.34815 20.0511C2.70281 20.5392 3.13209 20.9685 3.62024 21.3232C4.42656 21.909 5.37094 22.1713 6.53648 22.2976C7.67859 22.4213 9.11817 22.4213 10.9547 22.4213H11.0453C12.8818 22.4213 14.3214 22.4213 15.4635 22.2976C16.6291 22.1713 17.5734 21.909 18.3798 21.3232C18.8679 20.9685 19.2972 20.5392 19.6518 20.0511C20.5809 18.7724 20.7137 17.1068 20.7427 14.6803C20.7477 14.2661 20.416 13.9263 20.0018 13.9214C19.5876 13.9164 19.2478 14.2481 19.2428 14.6623C19.2129 17.1631 19.0445 18.335 18.4383 19.1694C18.1762 19.5302 17.8589 19.8475 17.4981 20.1096C16.9901 20.4787 16.3399 20.6939 15.302 20.8063C14.25 20.9203 12.8916 20.9213 11 20.9213C9.10843 20.9213 7.74999 20.9203 6.69804 20.8063C5.66013 20.6939 5.00992 20.4787 4.50191 20.1096C4.14111 19.8475 3.82382 19.5302 3.56168 19.1694C3.19259 18.6614 2.97745 18.0112 2.865 16.9733C2.75103 15.9213 2.75 14.5629 2.75 12.6713C2.75 10.7797 2.75103 9.4213 2.865 8.36936C2.97745 7.33144 3.19259 6.68123 3.56168 6.17322C3.82382 5.81242 4.14111 5.49513 4.50191 5.23299C5.33627 4.6268 6.50819 4.45844 9.00899 4.42846Z" fill="#0F6EAC"/>
                                    </svg>
                                </a>
                                <form action="{{ route('categories.destroy', $parent->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="flex items-center justify-center text-red-600 hover:text-red-800 text-sm">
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
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between mt-4 px-2 text-xs text-gray-600">
        <div class="mb-2 md:mb-0"></div>
        <div class="flex items-center space-x-2">
            @if (!$categories instanceof \Illuminate\Pagination\LengthAwarePaginator || !$categories->onFirstPage())
                <a href="{{ $categories->previousPageUrl() }}" class="px-3 py-1 border rounded hover:bg-gray-100">Sebelumnya</a>
            @endif
            <span class="px-3 py-1 border rounded bg-customBlue text-white">
                {{ $categories->currentPage() }}
            </span>
            @if ($categories->hasMorePages())
                <a href="{{ $categories->nextPageUrl() }}" class="px-3 py-1 border rounded hover:bg-gray-100">Berikutnya</a>
            @endif
        </div>
    </div>
</div>
@endsection
