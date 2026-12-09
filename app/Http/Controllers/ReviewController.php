<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Helper sementara
    private function currentUserId(): int
    {
        return Auth::id() ?? User::where('role', 'mahasiswa')->value('id') ?? 1;
    }

    public function index()
    {
        $reviews = Review::with(['user', 'company.category'])
            ->latest()
            ->paginate(10);

        $currentUserId = $this->currentUserId();

        return view('reviews.index', compact('reviews', 'currentUserId'));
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

        $userId = $this->currentUserId();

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
        if ($review->user_id !== $this->currentUserId()) {
            abort(403, 'Anda tidak berhak mengedit ulasan ini.');
        }

        $companies = Company::orderBy('name')->get();
        return view('reviews.edit', compact('review', 'companies'));
    }

    public function update(Request $request, Review $review)
    {
        if ($review->user_id !== $this->currentUserId()) {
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
        if ($review->user_id !== $this->currentUserId()) {
            abort(403, 'Anda tidak berhak menghapus ulasan ini.');
        }

        $review->delete();

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan magang berhasil dihapus.');
    }
}