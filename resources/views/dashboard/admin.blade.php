@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

    <!-- Cards Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-8">
        <!-- Total Dokumen -->
        <div class="bg-blue-100 border-l-4 border-blue-500 p-4 rounded shadow">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-md font-semibold">Total Dokumen</h2>
                    <p class="text-3xl font-bold text-blue-700">{{ $totalDokumen }}</p>
                    <p class="text-sm text-blue-600 mt-1">Pada {{ now()->format('d M Y') }}</p>
                </div>
                <div class="text-blue-500 text-3xl">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>

        <!-- Menunggu Validasi -->
        <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded shadow">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-md font-semibold">Menunggu Validasi</h2>
                    <p class="text-3xl font-bold text-red-700">{{ $menungguValidasi ?? 0 }}</p>
                    <p class="text-sm text-red-600 mt-1">Pada {{ now()->format('d M Y') }}</p>
                </div>
                <div class="text-red-500 text-3xl">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>

        <!-- Total Pengguna -->
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded shadow">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-md font-semibold">Total Pengguna</h2>
                    <p class="text-3xl font-bold text-green-700">{{ $totalUser }}</p>
                    <p class="text-sm text-green-600 mt-1">Pada {{ now()->format('d M Y') }}</p>
                </div>
                <div class="text-green-500 text-3xl">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>

        <!-- Kegiatan Finalisasi -->
        <div class="bg-purple-100 border-l-4 border-purple-500 p-4 rounded shadow">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-md font-semibold">Kegiatan Finalisasi</h2>
                    <p class="text-3xl font-bold text-purple-700">{{ $kegiatanFinal ?? 0 }}</p>
                    <p class="text-sm text-purple-600 mt-1">Pada {{ now()->format('d M Y') }}</p>
                </div>
                <div class="text-purple-500 text-3xl">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pie Chart -->
    <div class="bg-white p-4 rounded shadow max-w-md mx-auto">
        <h2 class="text-md font-bold mb-4 text-center">Jenis Arsip</h2>
        <p class="text-sm text-center text-gray-500 mb-2">Jumlah Arsip berdasarkan jenis arsip</p>
        <canvas id="arsipChart" width="280" height="280"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('arsipChart').getContext('2d');
    const totalKegiatan = @json($kegiatanAktif);
    const totalSurat = @json($totalDokumenSurat);
    const totalLainnya = @json($totalDokumenLainnya);
    const total = totalKegiatan + totalSurat + totalLainnya;

    // Plugin untuk teks di tengah donat
    const centerTextPlugin = {
        id: 'centerText',
        afterDraw(chart) {
            const { ctx, chartArea: { top, bottom, left, right } } = chart;
            ctx.save();
            ctx.font = 'bold 16px Open Sans';
            ctx.fillStyle = '#1f2937';
            ctx.textAlign = 'center';
            ctx.fillText(`${total} Dokumen`, (left + right) / 2, (top + bottom) / 2 + 6);
            ctx.restore();
        }
    };

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Surat', 'Lainnya', 'Kegiatan'],
            datasets: [{
                label: 'Jumlah Arsip',
                data: [totalSurat, totalLainnya, totalKegiatan],
                backgroundColor: ['#a78bfa', '#f87171', '#34d399'],
                borderWidth: 2,
                hoverOffset: 8
            }]
        },
        options: {
            cutout: '65%',
            plugins: {
                tooltip: {
                    callbacks: {
                        label(context) {
                            let value = context.parsed;
                            let percentage = total ? ((value / total) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} dokumen (${percentage}%)`;
                        }
                    }
                },
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        font: { size: 13 },
                        color: '#333'
                    }
                }
            }
        },
        plugins: [centerTextPlugin]
    });
});
</script>
@endsection
