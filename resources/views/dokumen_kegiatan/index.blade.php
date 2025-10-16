@extends('layouts.app')

@section('title', 'Daftar Kegiatan')
@section('title-page', 'Daftar Kegiatan')

@section('content')
@include('components.navigation_dk')

<div class="max-w-full bg-white shadow-lg border border-gray-200 rounded-lg p-6">
    
    <h2 class="text-xl font-bold mb-2">Daftar Dokumen Kegiatan</h2>
    <hr class="mt-2 mb-6 border-gray-300">

    @php
         $role = Auth::user()->role;
    @endphp

    {{-- Filter --}}
    <form method="GET" action="{{ route('kegiatan.index') }}" class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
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
            @if(in_array($role, ['Admin', 'Pegawai']))
                <a href="{{ route('kegiatan.tahap1') }}" class="text-sm px-4 py-2 bg-[#0F6EAC] text-white rounded-lg hover:bg-[#0c5b90] transition whitespace-nowrap">Tambah +</a>
            @endif
            <a href="{{ route('kegiatan.export.aktif', request()->all()) }}" class="text-sm px-4 py-2 border border-green-600 text-green-600 rounded-lg hover:bg-green-600 hover:text-white transition btn btn-success">
                Cetak
            </a>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="overflow-x-auto rounded border border-gray-200 shadow-sm">
        <table class="min-w-full table-auto text-sm font-sans">
            <thead class="bg-gray-100 text-center font-medium text-gray-700">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Nomor</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Ketua</th>
                    <th class="px-4 py-2">Umur Arsip</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatan as $item)
                    <tr class="text-center border-b hover:bg-[#E6F2FA]">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $item->nomor_kegiatan }}</td>
                        <td class="px-4 py-2">{{ $item->tanggal_kegiatan }}</td>
                        <td class="px-4 py-2">{{ $item->nama_kegiatan }}</td>
                        <td class="px-4 py-2">{{ $item->ketua_kegiatan }}</td>
                        <td class="px-4 py-2">{{ $item->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-2">{{ $item->status_global }}</td>
                        <td class="px-4 py-2 flex gap-2 items-center justify-center">
                        {{-- Detail --}}
                        <a href="{{ route('kegiatan.show', $item->id) }}" class="flex items-center justify-center text-green-700 text-xl" title="Lihat E-Doc">
                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 8.07031C7.58579 8.07031 7.25 8.4061 7.25 8.82031C7.25 9.23453 7.58579 9.57031 8 9.57031H11C11.4142 9.57031 11.75 9.23453 11.75 8.82031C11.75 8.4061 11.4142 8.07031 11 8.07031H8Z" fill="#0F6EAC"/>
                                <path d="M8 12.0703C7.58579 12.0703 7.25 12.4061 7.25 12.8203C7.25 13.2345 7.58579 13.5703 8 13.5703H16C16.4142 13.5703 16.75 13.2345 16.75 12.8203C16.75 12.4061 16.4142 12.0703 16 12.0703H8Z" fill="#0F6EAC"/>
                                <path d="M8 16.0703C7.58579 16.0703 7.25 16.4061 7.25 16.8203C7.25 17.2345 7.58579 17.5703 8 17.5703H11C11.4142 17.5703 11.75 17.2345 11.75 16.8203C11.75 16.4061 11.4142 16.0703 11 16.0703H8Z" fill="#0F6EAC"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M15.0257 2.09968C14.1685 2.07031 13.1711 2.07031 12.0111 2.07031H11.9548C10.1182 2.0703 8.67861 2.0703 7.53648 2.19404C6.37094 2.32032 5.42656 2.58264 4.62024 3.16847C4.13209 3.52312 3.70281 3.9524 3.34815 4.44055C2.76232 5.24687 2.50001 6.19125 2.37373 7.35679C2.24999 8.49892 2.24999 9.93853 2.25 11.7751V13.8656C2.24999 15.7021 2.24999 17.1417 2.37373 18.2838C2.50001 19.4494 2.76232 20.3938 3.34815 21.2001C3.70281 21.6882 4.13209 22.1175 4.62024 22.4722C5.42656 23.058 6.37094 23.3203 7.53648 23.4466C8.67859 23.5703 10.1182 23.5703 11.9547 23.5703H12.0453C13.8818 23.5703 15.3214 23.5703 16.4635 23.4466C17.6291 23.3203 18.5734 23.058 19.3798 22.4722C19.8679 22.1175 20.2972 21.6882 20.6518 21.2001C21.2377 20.3938 21.5 19.4494 21.6263 18.2838C21.75 17.1417 21.75 15.7021 21.75 13.8657V11.8093C21.75 10.6492 21.75 9.65184 21.7206 8.79463C21.6564 6.92119 21.4537 5.54421 20.6518 4.44055C20.2972 3.9524 19.8679 3.52312 19.3798 3.16847C18.2761 2.36661 16.8991 2.16387 15.0257 2.09968ZM5.50191 4.38199C6.00992 4.0129 6.66013 3.79776 7.69804 3.68531C8.74999 3.57134 10.1084 3.57031 12 3.57031C12.8483 3.57031 13.5918 3.57036 14.2518 3.58113C14.2562 4.05578 14.271 4.40521 14.3208 4.71981C14.7105 7.18019 16.6401 9.10983 19.1005 9.49952C19.4151 9.54935 19.7645 9.56412 20.2392 9.56849C20.25 10.2285 20.25 10.972 20.25 11.8203V13.8203C20.25 15.7119 20.249 17.0703 20.135 18.1223C20.0225 19.1602 19.8074 19.8104 19.4383 20.3184C19.1762 20.6792 18.8589 20.9965 18.4981 21.2586C17.9901 21.6277 17.3399 21.8429 16.302 21.9553C15.25 22.0693 13.8916 22.0703 12 22.0703C10.1084 22.0703 8.74999 22.0693 7.69804 21.9553C6.66013 21.8429 6.00992 21.6277 5.50191 21.2586C5.14111 20.9965 4.82382 20.6792 4.56168 20.3184C4.19259 19.8104 3.97745 19.1602 3.865 18.1223C3.75103 17.0703 3.75 15.7119 3.75 13.8203V11.8203C3.75 9.92874 3.75103 8.57031 3.865 7.51836C3.97745 6.48045 4.19259 5.83023 4.56168 5.32223C4.82382 4.96142 5.14111 4.64413 5.50191 4.38199ZM15.8023 4.48516C15.7699 4.28013 15.7575 4.0427 15.7528 3.63776C17.1131 3.73153 17.8986 3.94646 18.4981 4.38199C18.8589 4.64413 19.1762 4.96142 19.4383 5.32223C19.8738 5.92168 20.0888 6.70719 20.1826 8.06753C19.7776 8.06285 19.5402 8.05046 19.3352 8.01799C17.5166 7.72996 16.0904 6.3037 15.8023 4.48516Z" fill="#0F6EAC"/>
                            </svg>
                        </a>
                        {{-- Tombol Edit Draft per Tahap --}}
                        @if(in_array($item->status_global, ['draf', 'draf2', 'draf3', 'draf4']))
                            @php
                                $tahap = match($item->status_global) {
                                    'draf' => 1,
                                    'draf2' => 2,
                                    'draf3' => 3,
                                    'draf4' => 4,
                                };
                            @endphp
                            <a href="{{ route('kegiatan.edit.tahap' . $tahap, $item->id) }}" class=" flex items-center justify-centertext-blue-600 text-xl" title="Edit Tahap {{ $tahap }}">
                                <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd" clip-rule="evenodd" d="M16.4498 0.664307C15.8057 0.664307 15.2736 0.933806 14.77 1.31804C14.2929 1.68207 13.7631 2.21186 13.1278 2.8472L7.64689 8.32805C7.22601 8.74824 6.89322 9.08048 6.68912 9.50513C6.48503 9.92978 6.43348 10.3972 6.36829 10.9883L6.35059 11.1481C6.22865 12.2453 6.12814 13.1497 6.15115 13.862C6.17521 14.6071 6.33622 15.2895 6.86961 15.8229C7.403 16.3563 8.08545 16.5173 8.8305 16.5414C9.54288 16.5644 10.4472 16.4639 11.5444 16.3419L11.7042 16.3242C12.2953 16.2591 12.7628 16.2075 13.1874 16.0034C13.6121 15.7993 13.9443 15.4665 14.3645 15.0457L19.8453 9.56473C20.4807 8.92943 21.0105 8.39966 21.3745 7.92254C21.7587 7.41894 22.0282 6.88686 22.0282 6.24273C22.0282 5.5986 21.7587 5.06653 21.3745 4.56292C21.0105 4.08581 20.4807 3.55604 19.8453 2.92074L19.7718 2.84723C19.1365 2.21188 18.6067 1.68207 18.1296 1.31804C17.626 0.933806 17.0939 0.664307 16.4498 0.664307ZM19.2769 8.00922L14.6833 3.41559C15.089 3.01593 15.4027 2.72203 15.6799 2.51057C16.05 2.22814 16.2655 2.16431 16.4498 2.16431C16.6341 2.16431 16.8496 2.22814 17.2197 2.51057C17.6072 2.80621 18.0662 3.26298 18.7479 3.94464C19.4296 4.6263 19.8863 5.08532 20.182 5.4728C20.4644 5.84297 20.5282 6.05844 20.5282 6.24273C20.5282 6.42703 20.4644 6.6425 20.182 7.01267C19.9705 7.28982 19.6766 7.60357 19.2769 8.00922ZM13.6214 4.47497L18.2176 9.07116L13.3761 13.9126C12.8487 14.4401 12.7029 14.572 12.5376 14.6515C12.3723 14.7309 12.1783 14.7623 11.4369 14.8447C10.2669 14.9747 9.4706 15.0613 8.87891 15.0422C8.30734 15.0237 8.07658 14.9086 7.93027 14.7623C7.78396 14.616 7.66882 14.3852 7.65036 13.8136C7.63126 13.2219 7.71788 12.4256 7.84788 11.2556C7.93025 10.5143 7.96164 10.3202 8.04108 10.1549C8.12052 9.98964 8.25246 9.84388 8.7799 9.31644L13.6214 4.47497Z" fill="#69C429"/>
<path d="M8.73116 3.34277C9.14534 3.3378 9.47708 2.99802 9.47211 2.58383C9.46715 2.16965 9.12736 1.83791 8.71318 1.84288C6.28666 1.87196 4.62111 2.00474 3.3424 2.93377C2.85426 3.28843 2.42498 3.71771 2.07032 4.20585C1.48449 5.01218 1.22217 5.95656 1.0959 7.12209C0.972153 8.26423 0.97216 9.70383 0.972168 11.5404V11.6309C0.97216 13.4674 0.972153 14.907 1.0959 16.0491C1.22217 17.2147 1.48449 18.1591 2.07032 18.9654C2.42498 19.4535 2.85426 19.8828 3.3424 20.2375C4.14873 20.8233 5.09311 21.0856 6.25864 21.2119C7.40076 21.3356 8.84033 21.3356 10.6768 21.3356H10.7674C12.6039 21.3356 14.0436 21.3356 15.1857 21.2119C16.3512 21.0856 17.2956 20.8233 18.1019 20.2375C18.5901 19.8828 19.0194 19.4535 19.374 18.9654C20.303 17.6867 20.4358 16.0211 20.4649 13.5946C20.4699 13.1804 20.1381 12.8406 19.724 12.8357C19.3098 12.8307 18.97 13.1624 18.965 13.5766C18.935 16.0774 18.7667 17.2494 18.1605 18.0837C17.8984 18.4445 17.5811 18.7618 17.2203 19.0239C16.7122 19.393 16.062 19.6082 15.0241 19.7206C13.9722 19.8346 12.6137 19.8356 10.7222 19.8356C8.8306 19.8356 7.47216 19.8346 6.42021 19.7206C5.3823 19.6082 4.73208 19.393 4.22408 19.0239C3.86328 18.7618 3.54598 18.4445 3.28385 18.0837C2.91476 17.5757 2.69962 16.9255 2.58717 15.8876C2.4732 14.8356 2.47217 13.4772 2.47217 11.5856C2.47217 9.69405 2.4732 8.33561 2.58717 7.28366C2.69962 6.24575 2.91476 5.59553 3.28385 5.08753C3.54598 4.72673 3.86328 4.40943 4.22408 4.1473C5.05843 3.5411 6.23035 3.37275 8.73116 3.34277Z" fill="#69C429"/>
</svg>
                            </a>
                        @endif
                        {{-- Tombol Pindah ke Arsip Inaktif --}}
    
                        @if(in_array($role, ['Admin', 'Arsiparis']) && $item->status_global === 'Finalisasi')
                        <form action="{{ route('kegiatan.arsipkan', $item->id) }}" method="POST" onsubmit="return confirm('Pindahkan ke arsip inaktif?')" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" title="Arsipkan" class="flex items-center justify-center text-gray-600">
                                <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_2658_12428)">
<path d="M32.2783 28.25C31.8641 28.25 31.5283 28.5858 31.5283 29C31.5283 29.4142 31.8641 29.75 32.2783 29.75H40.2783C40.6925 29.75 41.0283 29.4142 41.0283 29C41.0283 28.5858 40.6925 28.25 40.2783 28.25H32.2783Z" fill="#FFD621"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M5.28305 2.25C4.92188 2.24998 4.60159 2.24997 4.33574 2.27436C4.05023 2.30056 3.76037 2.35926 3.48156 2.51751C3.02257 2.77802 2.67746 3.19888 2.47809 3.6868C2.36232 3.97013 2.31834 4.26374 2.29796 4.57222C2.27831 4.86965 2.27831 5.23324 2.27832 5.66923V12.005C2.27832 12.9328 2.27832 14.1394 2.30922 15.2097C2.32469 15.7455 2.34813 16.2561 2.38419 16.6854C2.41833 17.0919 2.4686 17.4963 2.55975 17.7769C3.12852 19.5274 4.50096 20.8998 6.25147 21.4686C7.11899 21.7505 8.16021 21.7503 9.86649 21.75H14.1902C15.8964 21.7503 16.9376 21.7505 17.8052 21.4686C19.5557 20.8998 20.9281 19.5274 21.4969 17.7768C21.7788 16.9093 21.7786 15.8681 21.7783 14.1618V13.8382C21.7786 12.1319 21.7788 11.0907 21.4969 10.2232C20.9281 8.47264 19.5557 7.10021 17.8052 6.53143C17.5706 6.45521 17.2315 6.41271 16.8991 6.3827C16.5422 6.35048 16.1099 6.32651 15.6434 6.30843C14.7093 6.27222 13.6067 6.25851 12.6325 6.25326C12.1622 6.25073 11.6515 5.84962 11.3719 5.1655L11.3625 5.14253C10.9487 4.12979 10.2442 3.28541 9.33992 2.77216C8.83677 2.48659 8.28935 2.36423 7.65697 2.30619C7.04447 2.24999 6.28879 2.24999 5.35005 2.25L5.28305 2.25ZM4.22197 3.82203C4.24227 3.81051 4.29583 3.78433 4.47281 3.76809C4.66187 3.75074 4.91247 3.75 5.31404 3.75C6.29718 3.75 6.98396 3.75074 7.5199 3.79992C8.04376 3.84799 8.35488 3.93784 8.59951 4.07669C9.17961 4.40594 9.6729 4.97318 9.97393 5.7099L9.98338 5.73301C10.3822 6.70872 11.3016 7.74612 12.6244 7.75324C13.5943 7.75846 14.6768 7.77209 15.5853 7.8073C16.0402 7.82493 16.4438 7.8477 16.7642 7.87663C17.1091 7.90776 17.2888 7.94084 17.3416 7.95801C18.6355 8.37841 19.6499 9.39282 20.0703 10.6867C20.2691 11.2984 20.2783 12.0803 20.2783 14C20.2783 15.9197 20.2691 16.7016 20.0703 17.3133C19.6499 18.6072 18.6355 19.6216 17.3416 20.042C16.7299 20.2408 15.948 20.25 14.0283 20.25H10.0283C8.10867 20.25 7.32671 20.2408 6.715 20.042C5.42114 19.6216 4.40673 18.6072 3.98633 17.3133C3.95512 17.2173 3.91362 16.9729 3.87893 16.5599C3.84617 16.1698 3.82372 15.6901 3.8086 15.1664C3.77838 14.1197 3.77832 12.9328 3.77832 12V5.69388C3.77832 5.22693 3.7787 4.91318 3.7947 4.67111C3.81033 4.4345 3.83837 4.32338 3.86664 4.25418C3.95322 4.0423 4.08719 3.89853 4.22197 3.82203Z" fill="#FFD621"/>
<g clip-path="url(#clip1_2658_12428)">
<path d="M14.2263 9.42524C14.116 9.3159 13.9379 9.31669 13.8286 9.42702C13.7192 9.53734 13.72 9.71542 13.8303 9.82476L14.4914 10.48C14.7598 10.7459 14.9438 10.9289 15.0683 11.084C15.1088 11.1344 15.1404 11.1788 15.1649 11.2188L9.52832 11.2188C9.37299 11.2188 9.24707 11.3447 9.24707 11.5C9.24707 11.6553 9.37299 11.7813 9.52832 11.7813L15.1649 11.7812C15.1404 11.8212 15.1088 11.8656 15.0683 11.916C14.9438 12.0711 14.7598 12.2541 14.4914 12.52L13.8303 13.1752C13.72 13.2846 13.7192 13.4627 13.8286 13.573C13.9379 13.6833 14.116 13.6841 14.2263 13.5748L14.8993 12.9077C15.1528 12.6565 15.36 12.4512 15.5069 12.2682C15.6597 12.078 15.7703 11.8849 15.7999 11.6531C15.8063 11.6022 15.8096 11.5511 15.8096 11.5C15.8096 11.4489 15.8063 11.3978 15.7999 11.3469C15.7703 11.1151 15.6597 10.922 15.5069 10.7318C15.36 10.5488 15.1528 10.3435 14.8993 10.0923L14.2263 9.42524Z" fill="#FFD621" stroke="#FFD621" stroke-width="0.5" stroke-linecap="round"/>
</g>
<g clip-path="url(#clip2_2658_12428)">
<path d="M10.8303 18.5748C10.9407 18.6841 11.1187 18.6833 11.2281 18.573C11.3374 18.4627 11.3366 18.2846 11.2263 18.1752L10.5652 17.52C10.2969 17.2541 10.1128 17.0711 9.98829 16.916C9.94782 16.8656 9.91624 16.8212 9.89173 16.7812L15.5283 16.7812C15.6837 16.7812 15.8096 16.6553 15.8096 16.5C15.8096 16.3447 15.6837 16.2187 15.5283 16.2187L9.89173 16.2188C9.91624 16.1788 9.94782 16.1344 9.98829 16.084C10.1128 15.9289 10.2969 15.7459 10.5652 15.48L11.2263 14.8248C11.3366 14.7154 11.3374 14.5373 11.2281 14.427C11.1187 14.3167 10.9407 14.3159 10.8303 14.4252L10.1573 15.0923C9.90382 15.3435 9.69664 15.5488 9.54972 15.7318C9.39693 15.922 9.28633 16.1151 9.25679 16.3469C9.25031 16.3978 9.24707 16.4489 9.24707 16.5C9.24707 16.5511 9.25031 16.6022 9.25679 16.6531C9.28633 16.8849 9.39693 17.078 9.54972 17.2682C9.69664 17.4512 9.90382 17.6565 10.1573 17.9077L10.8303 18.5748Z" fill="#FFD621" stroke="#FFD621" stroke-width="0.5" stroke-linecap="round"/>
</g>
</g>
<defs>
<clipPath id="clip0_2658_12428">
<rect width="24" height="24" fill="white" transform="translate(0.0283203)"/>
</clipPath>
<clipPath id="clip1_2658_12428">
<rect width="9" height="9" fill="white" transform="translate(8.02832 7)"/>
</clipPath>
<clipPath id="clip2_2658_12428">
<rect width="9" height="9" fill="white" transform="matrix(-1 0 0 -1 17.0283 21)"/>
</clipPath>
</defs>
</svg>

                            </button>
                        </form>
                        @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada kegiatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
        <div class="flex flex-col md:flex-row justify-between items-center mt-6 text-xs text-gray-600">
            <div>
                Menampilkan <strong>{{ $kegiatan->firstItem() }}</strong> - <strong>{{ $kegiatan->lastItem() }}</strong> dari total <strong>{{ $kegiatan->total() }}</strong> kegiatan
            </div>
            <div class="flex items-center space-x-2 mt-2 md:mt-0">
                @if (!$kegiatan->onFirstPage())
                    <a href="{{ $kegiatan->previousPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC] hover:text-white">Sebelumnya</a>
                @endif
                <span class="px-3 py-1 border border-[#0F6EAC] bg-[#0F6EAC] text-white rounded font-semibold">
                    {{ $kegiatan->currentPage() }}
                </span>
                @if ($kegiatan->hasMorePages())
                    <a href="{{ $kegiatan->nextPageUrl() }}" class="px-3 py-1 border border-[#0F6EAC] text-[#0F6EAC] rounded hover:bg-[#0F6EAC] hover:text-white">Berikutnya</a>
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
