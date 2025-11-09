<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalPemasukan = Todo::where('user_id', $user->id)
            ->where('type', 'pemasukan')
            ->sum('amount');

        $totalPengeluaran = Todo::where('user_id', $user->id)
            ->where('type', 'pengeluaran')
            ->sum('amount');

        $saldo = $totalPemasukan - $totalPengeluaran;

        $todos = Todo::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('pages.app.home', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'todos'
        ));
    }
}
