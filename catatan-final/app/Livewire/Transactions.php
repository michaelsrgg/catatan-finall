<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Transactions extends Component
{
    public $transactions = [];
    public $totalIncome = 0;
    public $totalExpense = 0;

    public function mount()
    {
        $this->loadTransactions();
    }

    public function loadTransactions()
    {
        // Ambil semua transaksi dari tabel
        $this->transactions = DB::table('transactions')->get();

        // Hitung total pemasukan dan pengeluaran
        $this->totalIncome = DB::table('transactions')->where('type', 'income')->sum('amount');
        $this->totalExpense = DB::table('transactions')->where('type', 'expense')->sum('amount');

        // Kirim event ke browser untuk update chart
        $this->dispatchBrowserEvent('updateChart', [
            'totalIncome' => $this->totalIncome,
            'totalExpense' => $this->totalExpense,
        ]);
    }

    public function render()
    {
        return view('app.transactions');
    }
}
