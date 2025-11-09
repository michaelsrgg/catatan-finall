<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    /**
     * Menampilkan semua catatan milik user yang login
     */
    public function index()
    {
        $todos = Todo::where('user_id', session('user')->id ?? 1)
                     ->orderBy('created_at', 'desc')
                     ->get();

        return view('app.todo.index', compact('todos'));
    }

    /**
     * Menyimpan catatan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
        }

        Todo::create([
            'user_id'     => session('user')->id ?? 1,
            'title'       => $request->title,
            'description' => $request->description,
            'cover'       => $path,
            'is_finished' => false,
            'amount'      => 0,
            'type'        => 'general',
        ]);

        return redirect()->route('app.todo.index')->with('success', 'Catatan berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit
     */
    public function edit($id)
    {
        $todo = Todo::findOrFail($id);
        return view('app.todo.edit', compact('todo'));
    }

    /**
     * Update catatan
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $todo = Todo::findOrFail($id);
        $path = $todo->cover;

        if ($request->hasFile('cover')) {
            if ($todo->cover) {
                Storage::disk('public')->delete($todo->cover);
            }
            $path = $request->file('cover')->store('covers', 'public');
        }

        $todo->update([
            'title'       => $request->title,
            'description' => $request->description,
            'cover'       => $path,
        ]);

        return redirect()->route('app.todo.index')->with('success', 'Catatan berhasil diperbarui!');
    }

    /**
     * Menghapus catatan
     */
    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);

        if ($todo->cover) {
            Storage::disk('public')->delete($todo->cover);
        }

        $todo->delete();

        return redirect()->route('app.todo.index')->with('success', 'Catatan berhasil dihapus!');
    }
}
