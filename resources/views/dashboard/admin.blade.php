@extends('layouts.dashboard')

@section('content')
<div class="container-fluid p-4">
    <h1 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Dashboard Admin</h1>

    {{-- Kartu Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-5">
            <h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">Total Produk</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalProducts }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-5">
            <h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">Total Pengguna</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalUsers }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-5">
            <h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">Pending Barang Masuk</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $pendingInCount }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-5">
            <h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">Pending Barang Keluar</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $pendingOutCount }}</p>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Aktivitas Stok Terbaru</h3>
        </div>
        <div class="p-0 overflow-x-auto">
            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="px-3 py-2 text-left">Waktu</th>
                        <th class="px-3 py-2 text-left">Produk</th>
                        <th class="px-3 py-2 text-left">Tipe</th>
                        <th class="px-3 py-2 text-right">Jumlah</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-left">User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentTransactions as $transaction)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3 text-sm">{{ $transaction->created_at->diffForHumans() }}</td>
                            <td class="px-3 py-3">{{ $transaction->product->name ?? 'N/A' }}</td>
                            <td class="px-3 py-3">{{ ucfirst($transaction->type) }}</td>
                            <td class="px-3 py-3 text-right font-medium">{{ $transaction->quantity }}</td>
                            <td class="px-3 py-3">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">{{ ucfirst($transaction->status) }}</span>
                            </td>
                            <td class="px-3 py-3">{{ $transaction->user->name ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-4 text-center text-gray-500">Belum ada aktivitas stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Grafik Stok Barang (Top 10)</h3>
        </div>
        <div class="p-4">
            {{-- Wadah untuk grafik --}}
            <div id="stockChart"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    if (typeof ApexCharts !== 'undefined' && document.getElementById('stockChart')) {
        const chartData = @json($productsForChart ?? []);
        const productNames = Object.keys(chartData);
        const stockValues = Object.values(chartData);

        if (productNames.length > 0) {
            const options = {
                chart: { type: 'bar', height: 350, toolbar: { show: false } },
                series: [{ name: 'Stok Tersedia', data: stockValues }],
                xaxis: { categories: productNames },
                yaxis: { title: { text: 'Jumlah Stok' } },
                plotOptions: { bar: { horizontal: false, columnWidth: '55%' } },
                dataLabels: { enabled: false },
                theme: { mode: localStorage.getItem('color-theme') || 'light' }
            };
            const chart = new ApexCharts(document.querySelector("#stockChart"), options);
            chart.render();
            const themeToggleBtn = document.getElementById('theme-toggle');
            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function() {
                    setTimeout(() => { 
                         chart.updateOptions({
                            theme: { mode: localStorage.getItem('color-theme') || 'light' }
                        });
                    }, 100);
                });
            }
        } else {
            document.getElementById('stockChart').innerHTML = '<p class="text-center text-gray-500">Belum ada data produk untuk ditampilkan di grafik.</p>';
        }
    }
</script>
@endpush