<div class="container py-4">
    <div class="row">
        <!-- KOLOM KIRI: DAFTAR TRANSAKSI -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="input-group w-75">
                            <span class="input-group-text bg-light border-0">🔍</span>
                            <input wire:model.live.debounce.300ms="search" class="form-control border-0 shadow-sm"
                                   placeholder="Cari berdasarkan judul atau jumlah...">
                        </div>
                        <div class="w-25">
                            <select wire:model.live="filterType" class="form-select shadow-sm">
                                <option value="all">Semua</option>
                                <option value="pemasukan">Pemasukan</option>
                                <option value="pengeluaran">Pengeluaran</option>
                            </select>
                        </div>
                    </div>

                    @forelse($transactions as $trx)
                        <div class="card mb-3 shadow-sm border-0 hover-shadow transition-all">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    @if($trx->cover)
                                        <img src="{{ asset('storage/' . $trx->cover) }}" alt="cover" width="60" height="60"
                                            class="rounded me-3 shadow-sm object-fit-cover">
                                    @else
                                        <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                            style="width:60px;height:60px;">📄</div>
                                    @endif
                                    <div>
                                        <h6 class="mb-1">{{ $trx->title }}</h6>
                                        <small class="text-muted">{{ $trx->created_at->format('d M Y H:i') }}</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <strong class="{{ $trx->type === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                        Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                    </strong><br>
                                    <span class="badge bg-{{ $trx->type === 'pemasukan' ? 'success' : 'danger' }}">
                                        {{ ucfirst($trx->type) }}
                                    </span>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-outline-primary"
                                                wire:click="editTransaction({{ $trx->id }})">Ubah</button>
                                        <button class="btn btn-sm btn-outline-danger"
                                                wire:click="deleteTransaction({{ $trx->id }})">Hapus</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted mt-4">Tidak ada catatan ditemukan.</p>
                    @endforelse

                    <div class="d-flex justify-content-center mt-3">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN -->
        <div class="col-md-4">
            <!-- FORM -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h5 class="text-center mb-3">Tambah / Ubah Catatan</h5>

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" wire:model.defer="title" class="form-control shadow-sm">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" wire:model.defer="amount" class="form-control shadow-sm">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select wire:model.defer="type" class="form-select shadow-sm">
                            <option value="pemasukan">Pemasukan</option>
                            <option value="pengeluaran">Pengeluaran</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cover</label>
                        <input type="file" wire:model="cover" class="form-control shadow-sm">
                        @error('cover') <small class="text-danger">{{ $message }}</small> @enderror

                        @if($cover)
                            <p class="mt-2 mb-0 text-muted">Preview cover baru:</p>
                            <img src="{{ $cover->temporaryUrl() }}" class="img-fluid rounded mt-2 shadow-sm" width="120">
                        @elseif($oldCover)
                            <p class="mt-2 mb-0 text-muted">Cover saat ini:</p>
                            <img src="{{ asset('storage/' . $oldCover) }}" class="img-fluid rounded mt-2 shadow-sm" width="120">
                        @endif
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-success" wire:click="saveTransaction">💾 Simpan</button>
                        <button class="btn btn-secondary" wire:click="resetForm">🔄 Reset</button>
                    </div>
                </div>
            </div>

            <!-- TOTAL & PERBANDINGAN -->
            <div class="card shadow-sm border-0 text-center mb-3">
                <div class="card-body">
                    <h6>Total Pemasukan</h6>
                    <h4 class="text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h4>
                    <hr>
                    <h6>Total Pengeluaran</h6>
                    <h4 class="text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h4>
                    <hr>
                    <h6>Perbandingan</h6>
                    <p class="mb-1">💰 Pemasukan: <strong>{{ $incomePercent }}%</strong></p>
                    <p>💸 Pengeluaran: <strong>{{ $expensePercent }}%</strong></p>
                </div>
            </div>

            <!-- GRAFIK DONAT -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body text-center">
                    <h6 class="mb-3">📊 Grafik Perbandingan</h6>
                    <div id="chartDonut" style="min-height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('swal', event => {
            Swal.fire({
                icon: event.detail.type,
                title: event.detail.message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
        });
    </script>

    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('livewire:load', function () {
            function renderChart() {
                const chartEl = document.querySelector("#chartDonut");
                chartEl.innerHTML = "";

                const chart = new ApexCharts(chartEl, {
                    chart: {
                        type: 'donut',
                        height: 320,
                        toolbar: { show: false }
                    },
                    series: [{{ $totalIncome }}, {{ $totalExpense }}],
                    labels: ['Pemasukan', 'Pengeluaran'],
                    colors: ['#28a745', '#dc3545'],
                    legend: { position: 'bottom' },
                    dataLabels: {
                        enabled: true,
                        formatter: function (val) {
                            return val.toFixed(1) + '%';
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                            }
                        }
                    },
                    responsive: [{
                        breakpoint: 576,
                        options: { chart: { height: 250 } }
                    }]
                });

                chart.render();
            }

            renderChart();
            Livewire.on('refreshList', renderChart);
        });
    </script>
</div>
