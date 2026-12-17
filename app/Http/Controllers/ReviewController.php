<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::approved()->with(['user', 'company.category']);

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

        // Pencarian kata kunci pada judul, isi, posisi, atau aspek terstruktur
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('content', 'like', "%{$keyword}%")
                  ->orWhere('position', 'like', "%{$keyword}%")
                  ->orWhere('hard_skills', 'like', "%{$keyword}%");
            });
        }

        // Urutkan: tertinggi, terendah, atau terbaru
        if ($request->sort === 'highest') {
            $query->orderByDesc('rating_overall')->latest();
        } elseif ($request->sort === 'lowest') {
            $query->orderBy('rating_overall')->latest();
        } else {
            $query->latest();
        }

        $reviews = $query->paginate(10)->withQueryString();

        // Daftar perusahaan terverifikasi beserta rata-rata rating & jumlah ulasan yang disetujui
        $companies = Company::verified()
            ->withCount(['reviews as reviews_count' => fn ($q) => $q->approved()])
            ->withAvg(['reviews as reviews_avg_rating_overall' => fn ($q) => $q->approved()], 'rating_overall')
            ->orderBy('name')
            ->get();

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

    public function create(Request $request)
    {
        $companies = Company::verified()->orderBy('name')->get();
        $selectedCompanyId = $request->query('company_id');

        return view('reviews.create', compact('companies', 'selectedCompanyId'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateReview($request, false);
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

        $proofPath = $request->file('proof')->store('review_proofs', 'public');
        unset($validated['proof']);

        Review::create(array_merge($validated, [
            'user_id'    => $userId,
            'proof_path' => $proofPath,
            'status'     => Review::STATUS_PENDING,
        ]));

        return redirect()->route('my-reviews')
            ->with('success', 'Ulasan magang berhasil dikirim dan sedang menunggu verifikasi Admin.');
    }

    public function edit(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengedit ulasan ini.');
        }

        $companies = Company::verified()->orderBy('name')->get();
        return view('reviews.edit', compact('review', 'companies'));
    }

    public function update(Request $request, Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak memperbarui ulasan ini.');
        }

        $validated = $this->validateReview($request, true);

        // Cegah duplikasi jika user mengganti perusahaan ke perusahaan yang sudah pernah diulas
        $duplicate = Review::where('user_id', Auth::id())
            ->where('company_id', $validated['company_id'])
            ->where('id', '!=', $review->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->with('error', 'Anda sudah memiliki ulasan lain untuk perusahaan tersebut.');
        }

        $updateData = collect($validated)->except('proof')->toArray();

        if ($request->hasFile('proof')) {
            if ($review->proof_path && Storage::disk('public')->exists($review->proof_path)) {
                Storage::disk('public')->delete($review->proof_path);
            }
            $updateData['proof_path'] = $request->file('proof')->store('review_proofs', 'public');
        }

        // Ulasan yang diedit masuk antrean moderasi ulang
        $updateData['status'] = Review::STATUS_PENDING;
        $updateData['rejection_reason'] = null;

        $review->update($updateData);

        return redirect()->route('my-reviews')
            ->with('success', 'Ulasan magang berhasil diperbarui dan menunggu verifikasi ulang Admin.');
    }

    public function destroy(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus ulasan ini.');
        }

        if ($review->proof_path && Storage::disk('public')->exists($review->proof_path)) {
            Storage::disk('public')->delete($review->proof_path);
        }

        $review->delete();

        return redirect()->route('my-reviews')
            ->with('success', 'Ulasan magang berhasil dihapus.');
    }

    private function validateReview(Request $request, bool $isUpdate): array
    {
        return $request->validate([
            'company_id'            => [
                'required',
                Rule::exists('companies', 'id')->where('is_verified', true),
            ],
            'rating_overall'        => ['required', 'integer', 'min:1', 'max:5'],
            'title'                 => ['required', 'string', 'max:150'],
            'content'               => ['required', 'string', 'min:20'],
            // Informasi Syarat & Kualifikasi Magang
            'position'              => ['required', 'string', 'max:120'],
            'work_scheme'           => ['required', Rule::in(Review::WORK_SCHEMES)],
            'academic_requirements' => ['required', 'string', 'min:3', 'max:500'],
            'required_documents'    => ['required', 'string', 'min:3', 'max:500'],
            'hard_skills'           => ['required', 'string', 'min:3', 'max:500'],
            'selection_stages'      => ['required', 'string', 'min:3', 'max:500'],
            // Bukti magang (JPG/PNG/PDF maksimal 2 MB)
            'proof'                 => [
                $isUpdate ? 'nullable' : 'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ], [
            'company_id.exists'     => 'Perusahaan yang dipilih belum terverifikasi atau tidak valid.',
            'proof.required'        => 'Bukti magang (sertifikat, ID card, atau undangan interview) wajib diunggah.',
            'proof.mimes'           => 'Bukti magang harus berformat JPG, PNG, atau PDF.',
            'proof.max'             => 'Ukuran file bukti magang maksimal 2 MB.',
        ]);
    }
}