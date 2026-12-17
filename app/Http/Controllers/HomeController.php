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
            'companies'  => Company::count(),
            'reviews'    => Review::count(),
            'categories' => Category::count(),
        ];

        $categories = Category::withCount('companies')
            ->orderBy('name')
            ->get();

        // 6 perusahaan teratas berdasarkan rata-rata rating & jumlah ulasan
        $featuredCompanies = Company::with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating_overall')
            ->orderByDesc('reviews_avg_rating_overall')
            ->orderByDesc('reviews_count')
            ->orderBy('name')
            ->take(6)
            ->get();

        // 3 ulasan magang terbaru sebagai pratinjau di beranda
        $latestReviews = Review::with(['user', 'company.category'])
            ->latest()
            ->take(3)
            ->get();

        return view('welcome', compact('stats', 'categories', 'featuredCompanies', 'latestReviews'));
    }
}