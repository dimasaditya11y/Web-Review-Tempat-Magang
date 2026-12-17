<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminReviewController extends Controller
{
    private function ensureAdmin(): void
    {
        if (! Auth::check() || ! Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = Review::with(['user', 'company']);

        if ($request->filled('status') && in_array($request->status, [
            Review::STATUS_PENDING,
            Review::STATUS_APPROVED,
            Review::STATUS_REJECTED,
        ], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%")
                  ->orWhere('position', 'like', "%{$keyword}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$keyword}%"))
                  ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$keyword}%"));
            });
        }

        // Prioritaskan ulasan pending di bagian atas agar cepat diverifikasi Admin
        $reviews = $query
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'approved' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'pending_reviews'  => Review::pending()->count(),
            'approved_reviews' => Review::approved()->count(),
            'rejected_reviews' => Review::rejected()->count(),
            'total_reviews'    => Review::count(),
            'total_companies'  => Company::count(),
            'average_rating'   => round((float) Review::approved()->avg('rating_overall'), 1),
        ];

        return view('admin.index', compact('reviews', 'stats'));
    }

    public function approve(Review $review)
    {
        $this->ensureAdmin();

        $review->update([
            'status'           => Review::STATUS_APPROVED,
            'rejection_reason' => null,
        ]);

        return back()->with('success', "Ulasan \"{$review->title}\" berhasil disetujui dan tayang publik.");
    }

    public function reject(Request $request, Review $review)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $review->update([
            'status'           => Review::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'] ?? null,
        ]);

        return back()->with('success', "Ulasan \"{$review->title}\" telah ditolak.");
    }

    public function destroy(Review $review)
    {
        $this->ensureAdmin();

        if ($review->proof_path && Storage::disk('public')->exists($review->proof_path)) {
            Storage::disk('public')->delete($review->proof_path);
        }

        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus secara permanen oleh Admin.');
    }
}
