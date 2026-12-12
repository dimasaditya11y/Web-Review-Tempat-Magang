<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\JsonResponse;

class CompanyReviewController extends Controller
{
    public function index(int $id): JsonResponse
    {
        $company = Company::with(['category', 'reviews' => function ($query) {
            $query->with('user:id,name,role')->latest();
        }])->find($id);

        if (! $company) {
            return response()->json([
                'success' => false,
                'message' => 'Perusahaan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data ulasan perusahaan berhasil diambil.',
            'data'    => [
                'company' => [
                    'id'             => $company->id,
                    'name'           => $company->name,
                    'category'       => $company->category?->name,
                    'city'           => $company->city,
                    'website'        => $company->website,
                    'description'    => $company->description,
                    'average_rating' => $company->averageRating(),
                    'total_reviews'  => $company->reviews->count(),
                ],
                'reviews' => $company->reviews->map(function ($review) {
                    return [
                        'id'             => $review->id,
                        'rating_overall' => $review->rating_overall,
                        'title'          => $review->title,
                        'content'        => $review->content,
                        'author'         => [
                            'name' => $review->user?->name,
                            'role' => $review->user?->role,
                        ],
                        'created_at'     => $review->created_at?->toIso8601String(),
                    ];
                }),
            ],
        ], 200);
    }
}