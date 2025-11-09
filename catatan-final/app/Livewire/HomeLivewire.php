<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Todo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HomeLivewire extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public $title;
    public $amount;
    public $type = 'pemasukan';
    public $transactionId;
    public $cover;
    public $oldCover;

    public $search = '';
    public $filterType = 'all';
    public $auth;

    protected $rules = [
        'title' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'type' => 'required|in:pemasukan,pengeluaran',
        'cover' => 'nullable|image|max:2048',
    ];

    protected $listeners = ['refreshList' => '$refresh'];

    public function mount()
    {
        $this->auth = Auth::user();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function resetForm()
    {
        $this->title = '';
        $this->amount = '';
        $this->type = 'pemasukan';
        $this->transactionId = null;
        $this->cover = null;
        $this->oldCover = null;
    }

    public function saveTransaction()
    {
        $this->validate();

        try {
            if ($this->transactionId) {
                $t = Todo::findOrFail($this->transactionId);

                if ($this->cover) {
                    if ($t->cover && Storage::disk('public')->exists($t->cover)) {
                        Storage::disk('public')->delete($t->cover);
                    }
                    $path = $this->cover->store('covers', 'public');
                    $t->cover = $path;
                }

                $t->update([
                    'title' => $this->title,
                    'description' => $this->amount,
                    'amount' => $this->amount,
                    'type' => $this->type,
                    'cover' => $t->cover,
                ]);

                $this->dispatch('swal', type: 'success', message: 'Data berhasil diperbarui!');
            } else {
                $path = $this->cover ? $this->cover->store('covers', 'public') : null;

                Todo::create([
                    'user_id' => $this->auth->id,
                    'title' => $this->title,
                    'description' => $this->amount,
                    'amount' => $this->amount,
                    'type' => $this->type,
                    'cover' => $path,
                ]);

                $this->dispatch('swal', type: 'success', message: 'Data berhasil ditambahkan!');
            }

            $this->resetForm();
            $this->dispatch('refreshList');
        } catch (\Exception $e) {
            $this->dispatch('swal', type: 'error', message: 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    public function editTransaction($id)
    {
        $t = Todo::findOrFail($id);
        $this->transactionId = $t->id;
        $this->title = $t->title;
        $this->amount = $t->amount ?? $t->description;
        $this->type = $t->type ?? 'pemasukan';
        $this->oldCover = $t->cover;
        $this->cover = null;
    }

    public function deleteTransaction($id)
    {
        try {
            $t = Todo::findOrFail($id);
            if ($t->cover && Storage::disk('public')->exists($t->cover)) {
                Storage::disk('public')->delete($t->cover);
            }
            $t->delete();

            $this->dispatch('swal', type: 'success', message: 'Data berhasil dihapus!');
            $this->dispatch('refreshList');
        } catch (\Exception $e) {
            $this->dispatch('swal', type: 'error', message: 'Gagal menghapus data!');
        }
    }

    public function render()
    {
        $query = Todo::where('user_id', $this->auth->id);

        // 🔍 Pencarian
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('amount', 'like', '%' . $this->search . '%');
            });
        }

        // 🎯 Filter jenis
        if ($this->filterType !== 'all') {
            $query->where('type', $this->filterType);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

        // 💰 Hitung total pemasukan dan pengeluaran
        $totalIncome = Todo::where('user_id', $this->auth->id)
            ->where('type', 'pemasukan')
            ->sum('amount');

        $totalExpense = Todo::where('user_id', $this->auth->id)
            ->where('type', 'pengeluaran')
            ->sum('amount');

        // 📊 Hitung persentase
        $totalAll = $totalIncome + $totalExpense;
        $incomePercent = $totalAll > 0 ? round(($totalIncome / $totalAll) * 100, 2) : 0;
        $expensePercent = $totalAll > 0 ? round(($totalExpense / $totalAll) * 100, 2) : 0;

        return view('livewire.home-livewire', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'incomePercent',
            'expensePercent'
        ));
    }
}
