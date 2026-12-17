<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'companies'  => Company::verified()->count(),
            'reviews'    => Review::approved()->count(),
            'categories' => Category::count(),
        ];

        $categories = Category::withCount(['companies' => fn ($q) => $q->verified()])
            ->orderBy('name')
            ->get();

        // 6 perusahaan terverifikasi teratas berdasarkan rata-rata rating & jumlah ulasan terverifikasi
        $featuredCompanies = Company::verified()
            ->with('category')
            ->withCount(['reviews as reviews_count' => fn ($q) => $q->approved()])
            ->withAvg(['reviews as reviews_avg_rating_overall' => fn ($q) => $q->approved()], 'rating_overall')
            ->orderByDesc('reviews_avg_rating_overall')
            ->orderByDesc('reviews_count')
            ->orderBy('name')
            ->take(6)
            ->get();

        // 3 ulasan magang terverifikasi terbaru sebagai pratinjau di beranda
        $latestReviews = Review::approved()
            ->with(['user', 'company.category'])
            ->latest()
            ->take(3)
            ->get();

        return view('welcome', compact('stats', 'categories', 'featuredCompanies', 'latestReviews'));
    }
}
