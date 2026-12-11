<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminReviewController extends Controller
{
    private function ensureAdmin(): void
    {
        // Fallback sementara
        $role = Auth::check() ? Auth::user()->role : 'admin';

        if ($role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = Review::with(['user', 'company'])->latest();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where('title', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%")
                  ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$keyword}%"))
                  ->orWhereHas('company', fn ($q) => $q->where('name', 'like', "%{$keyword}%"));
        }

        $reviews = $query->paginate(15)->withQueryString();

        $stats = [
            'total_reviews'   => Review::count(),
            'total_companies' => Company::count(),
            'average_rating'  => round((float) Review::avg('rating_overall'), 1),
        ];

        return view('admin.index', compact('reviews', 'stats'));
    }

    public function destroy(Review $review)
    {
        $this->ensureAdmin();

        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus oleh Admin.');
    }
}