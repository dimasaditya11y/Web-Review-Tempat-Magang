<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\JsonResponse;

class CompanyReviewController extends Controller
{
    public function index(int $id): JsonResponse
    {
        $company = Company::verified()
            ->with([
                'category',
                'approvedReviews' => function ($query) {
                    $query->with('user:id,name,role')->latest();
                },
            ])
            ->find($id);

        if (! $company) {
            return response()->json([
                'success' => false,
                'message' => 'Perusahaan tidak ditemukan atau belum terverifikasi.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data profil perusahaan dan ulasan terverifikasi berhasil diambil.',
            'data'    => [
                'company' => [
                    'id'             => $company->id,
                    'name'           => $company->name,
                    'category'       => $company->category?->name,
                    'city'           => $company->city,
                    'website'        => $company->website,
                    'description'    => $company->description,
                    'is_verified'    => $company->is_verified,
                    'average_rating' => $company->averageRating(),
                    'total_reviews'  => $company->approvedReviews->count(),
                ],
                'reviews' => $company->approvedReviews->map(function ($review) {
                    return [
                        'id'             => $review->id,
                        'rating_overall' => $review->rating_overall,
                        'title'          => $review->title,
                        'content'        => $review->content,
                        'internship_qualifications' => [
                            'position'              => $review->position,
                            'work_scheme'           => $review->work_scheme,
                            'academic_requirements' => $review->academic_requirements,
                            'required_documents'    => $review->required_documents,
                            'hard_skills'           => $review->hard_skills,
                            'selection_stages'      => $review->selection_stages,
                        ],
                        'has_proof'      => (bool) $review->proof_path,
                        'status'         => $review->status,
                        'author'         => [
                            'name' => $review->user?->name,
                            'role' => $review->user?->role,
                        ],
                        'created_at'     => $review->created_at?->toIso8601String(),
                    ];
                })->values(),
            ],
        ], 200);
    }
}
