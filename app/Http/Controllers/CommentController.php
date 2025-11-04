<?php
// app/Http/Controllers/CommentController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::latest()->get();
        return view('comments', compact('comments'));
    }

    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'comment' => 'required|string|max:1000'
        ]);

        // Simpan ke database
        $comment = Comment::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'comment' => $validated['comment'],
            'ip_address' => $request->ip()
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('comments.index')
                         ->with('success', 'Komentar berhasil dikirim!');
    }
}