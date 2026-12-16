<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'company.category']);

        // Filter berdasarkan perusahaan
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Filter berdasarkan rating bintang (1-5)
        if ($request->filled('rating')) {
            $query->where('rating_overall', $request->rating);
        }

        // Filter berdasarkan peran penulis (mahasiswa / alumni)
        if ($request->filled('role')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', $request->role);
            });
        }

        // Pencarian kata kunci pada judul atau isi ulasan
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%");
            });
        }

        // Urutkan: tertinggi, terendah, atau terbaru
        if ($request->sort === 'highest') {
            $query->orderByDesc('rating_overall');
        } elseif ($request->sort === 'lowest') {
            $query->orderBy('rating_overall');
        } else {
            $query->latest();
        }

        $reviews = $query->paginate(10)->withQueryString();

        // Daftar perusahaan beserta rata-rata rating dan jumlah ulasan
        $companies = Company::withCount('reviews')
            ->withAvg('reviews', 'rating_overall')
            ->orderBy('name')
            ->get();

        // Bernilai null jika guest (belum login), sehingga tombol Edit/Hapus tidak muncul untuk guest
        $currentUserId = Auth::id();

        return view('reviews.index', compact('reviews', 'companies', 'currentUserId'));
    }

    public function myReviews()
    {
        $reviews = Review::with(['company.category', 'user'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('reviews.my', compact('reviews'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        return view('reviews.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id'     => 'required|exists:companies,id',
            'rating_overall' => 'required|integer|min:1|max:5',
            'title'          => 'required|string|max:150',
            'content'        => 'required|string|min:20',
        ]);

        $userId = Auth::id();

        // Cegah 1 user mengulas perusahaan yang sama lebih dari sekali
        $alreadyReviewed = Review::where('user_id', $userId)
            ->where('company_id', $validated['company_id'])
            ->exists();

        if ($alreadyReviewed) {
            return back()
                ->withInput()
                ->with('error', 'Anda sudah pernah menulis ulasan untuk perusahaan ini.');
        }

        $validated['user_id'] = $userId;
        Review::create($validated);

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan magang berhasil ditambahkan.');
    }

    public function edit(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengedit ulasan ini.');
        }

        $companies = Company::orderBy('name')->get();
        return view('reviews.edit', compact('review', 'companies'));
    }

    public function update(Request $request, Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak memperbarui ulasan ini.');
        }

        $validated = $request->validate([
            'company_id'     => 'required|exists:companies,id',
            'rating_overall' => 'required|integer|min:1|max:5',
            'title'          => 'required|string|max:150',
            'content'        => 'required|string|min:20',
        ]);

        $review->update($validated);

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan magang berhasil diperbarui.');
    }

    public function destroy(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus ulasan ini.');
        }

        $review->delete();

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan magang berhasil dihapus.');
    }
}