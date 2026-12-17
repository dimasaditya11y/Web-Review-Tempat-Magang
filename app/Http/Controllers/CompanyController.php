<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Category;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::verified()
            ->with('category')
            ->withCount(['reviews as reviews_count' => fn ($q) => $q->approved()])
            ->withAvg(['reviews as reviews_avg_rating_overall' => fn ($q) => $q->approved()], 'rating_overall');

        if ($request->filled('search')) {
            $keyword = trim($request->search);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('city', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        match ($request->sort) {
            'highest'       => $query->orderByDesc('reviews_avg_rating_overall')->orderBy('name'),
            'most_reviewed' => $query->orderByDesc('reviews_count')->orderBy('name'),
            'latest'        => $query->latest(),
            default         => $query->orderBy('name'),
        };

        $companies = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('companies.index', compact('companies', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('companies.create', compact('categories'));
    }

    public function store(StoreCompanyRequest $request)
    {
        $data = $request->validated();
        $data['is_verified'] = false;

        Company::create($data);

        return redirect()->route('companies.index')
            ->with('status', 'Profil perusahaan baru berhasil diajukan dan sedang menunggu verifikasi Admin.');
    }

    public function show(Request $request, Company $company)
    {
        if (! $company->is_verified && ! (Auth::check() && Auth::user()->isAdmin())) {
            abort(404);
        }

        $company->load('category')
            ->loadCount(['reviews as reviews_count' => fn ($q) => $q->approved()]);

        $reviewQuery = $company->approvedReviews()->with('user');

        // Filter berdasarkan rating spesifik (1-5)
        if ($request->filled('rating')) {
            $reviewQuery->where('rating_overall', $request->rating);
        }

        // Filter berdasarkan status penulis (mahasiswa / alumni)
        if ($request->filled('role') && in_array($request->role, ['mahasiswa', 'alumni'], true)) {
            $reviewQuery->whereHas('user', fn ($q) => $q->where('role', $request->role));
        }

        // Urutkan berdasarkan rating tertinggi, terendah, atau terbaru
        if ($request->sort === 'highest') {
            $reviewQuery->orderByDesc('rating_overall')->latest();
        } elseif ($request->sort === 'lowest') {
            $reviewQuery->orderBy('rating_overall')->latest();
        } else {
            $reviewQuery->latest();
        }

        $reviews = $reviewQuery->paginate(5)->withQueryString();
        $averageRating = $company->averageRating();

        return view('companies.show', compact('company', 'reviews', 'averageRating'));
    }
}
