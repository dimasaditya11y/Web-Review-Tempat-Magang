<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Category;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating_overall');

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
        Company::create($request->validated());

        return redirect()->route('companies.index')
            ->with('status', 'Profil perusahaan baru berhasil diajukan.');
    }

    public function show(Company $company)
    {
        $company->load('category')->loadCount('reviews');

        $reviews = $company->reviews()
            ->with('user')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $averageRating = $company->averageRating();

        return view('companies.show', compact('company', 'reviews', 'averageRating'));
    }
}