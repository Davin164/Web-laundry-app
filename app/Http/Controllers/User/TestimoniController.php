<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Testimoni; // WAJIB: Tambahkan ini agar model terbaca
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahkan ini untuk Auth

class TestimoniController extends Controller
{
    public function index()
    {
        return view('user.testimoni.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:5'
        ]);

        // Gunakan Testimoni::create secara langsung karena sudah di-import di atas
        Testimoni::create([
            'user_id' => Auth::id(), // Gunakan Auth::id() lebih aman
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Terima kasih atas testimoninya!');
    }

    public function list()
    {
        // Gunakan Testimoni::with...
        $testimonis = Testimoni::with('user')
            ->where('is_visible', true)
            ->latest()
            ->paginate(12);

        return view('user.testimoni.list', compact('testimonis'));
    }
}
