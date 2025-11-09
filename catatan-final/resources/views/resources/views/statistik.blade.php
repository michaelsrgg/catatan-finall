@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold mb-6 text-center">📊 Statistik Pemasukan & Pengeluaran</h2>

    <div class="bg-white shadow-xl rounded-2xl p-6">
        <div id="chart" class="w-full h-[400px]"></div>
    </div>
</div>

{{-- CDN ApexCharts --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Data dari backend Laravel
        const pemasukan = {{ $pemasukan }};
        const pengeluaran = {{ $pengeluaran }};

        var options = {
            series: [{
                name: 'Jumlah (Rp)',
                data: [pemasukan, pengeluaran]
            }],
            chart: {
                type: 'bar',
                height: 400,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 8,
                    columnWidth: '50%',
                    distributed: true
                },
            },
            colors: ['#22c55e', '#ef4444'], // Hijau & Merah
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return 'Rp ' + val.toLocaleString('id-ID');
                },
                style: {
                    colors: ['#333']
                }
            },
            xaxis: {
                categories: ['Pemasukan', 'Pengeluaran'],
                labels: {
                    style: {
                        fontSize: '14px',
                        fontWeight: 600
                    }
                }
            },
            yaxis: {
                labels: {
                    formatter: function (val) {
                        return 'Rp ' + val.toLocaleString('id-ID');
                    }
                },
                title: {
                    text: 'Jumlah Uang (Rp)'
                }
            },
            title: {
                text: 'Perbandingan Keuangan Anda',
                align: 'center',
                style: {
                    fontSize: '18px',
                    fontWeight: 700
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return 'Rp ' + val.toLocaleString('id-ID');
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
    });
</script>
@endsection
