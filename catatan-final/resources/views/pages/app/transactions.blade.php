<div class="container py-4">
    <h2 class="mb-4 text-center fw-bold">📊 Statistik Keuangan</h2>

    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h5>Total Pemasukan</h5>
                    <h3 class="text-success fw-bold">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h5>Total Pengeluaran</h5>
                    <h3 class="text-danger fw-bold">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Donut --}}
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5 class="text-center mb-3">Perbandingan Pemasukan vs Pengeluaran</h5>
            <div id="transactionChart" style="height: 350px;"></div>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5 class="mb-3">Daftar Transaksi</h5>
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Jumlah</th>
                        <th>Tipe</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $trx)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $trx->title }}</td>
                            <td>Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                            <td class="{{ $trx->type == 'income' ? 'text-success' : 'text-danger' }}">
                                {{ ucfirst($trx->type) }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Script ApexCharts --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    let chart;

    function renderChart(income, expense) {
        const options = {
            chart: {
                type: 'donut',
                height: 350
            },
            series: [income, expense],
            labels: ['Pemasukan', 'Pengeluaran'],
            colors: ['#28a745', '#dc3545'],
            legend: { position: 'bottom' },
            dataLabels: { enabled: true }
        };

        if (chart) {
            chart.updateSeries([income, expense]);
        } else {
            chart = new ApexCharts(document.querySelector("#transactionChart"), options);
            chart.render();
        }
    }

    window.addEventListener('updateChart', event => {
        console.log("Chart updated:", event.detail);
        const { totalIncome, totalExpense } = event.detail;
        renderChart(totalIncome, totalExpense);
    });
</script>
