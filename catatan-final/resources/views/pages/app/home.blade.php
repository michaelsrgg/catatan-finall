@extends('layouts.app')

@section('content')
<div class="container mt-4">
    {{-- 🔹 Header halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">Dashboard Keuangan</h3>
    </div>

    {{-- 🔹 Komponen Livewire utama --}}
    @livewire('home-livewire')

    {{-- 🔹 Statistik singkat --}}
    <div class="row mt-5">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h5 class="card-title text-success fw-bold">Total Pemasukan</h5>
                    <h3 class="fw-bold">
                        Rp {{ number_format(\App\Models\Todo::where('user_id', auth()->id())->where('type', 'pemasukan')->sum('amount'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-danger">
                <div class="card-body">
                    <h5 class="card-title text-danger fw-bold">Total Pengeluaran</h5>
                    <h3 class="fw-bold">
                        Rp {{ number_format(\App\Models\Todo::where('user_id', auth()->id())->where('type', 'pengeluaran')->sum('amount'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔹 Grafik perbandingan (ApexCharts) --}}
    <div class="card mt-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-center fw-bold">Perbandingan Pemasukan & Pengeluaran</h5>
            <div id="chart" style="height: 350px;"></div>
        </div>
    </div>
</div>

{{-- ✅ Script ApexCharts --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var options = {
            chart: {
                type: 'donut',
                height: 350
            },
            labels: ['Pemasukan', 'Pengeluaran'],
            series: [
                {{ \App\Models\Todo::where('user_id', auth()->id())->where('type', 'pemasukan')->sum('amount') }},
                {{ \App\Models\Todo::where('user_id', auth()->id())->where('type', 'pengeluaran')->sum('amount') }}
            ],
            colors: ['#28a745', '#dc3545'],
            legend: {
                position: 'bottom'
            },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val.toFixed(1) + '%';
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
    });
</script>
@endsection
