<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    /**
     * Lista las reseñas registradas con opción de filtrar por proyecto o usuario evaluado.
     */
    public function index(Request $request): JsonResponse
    {
        $reviews = Review::with([
            'project:id,title',
            'reviewer:id,name,last_name',
        ])
            ->when($request->filled('project_id'), fn ($q) => $q->where('project_id', $request->integer('project_id')))
            ->when($request->filled('reviewed_id'), fn ($q) => $q->where('reviewed_id', $request->integer('reviewed_id')))
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $reviews,
        ]);
    }
    /**
     * Registra una nueva reseña asociando automáticamente al usuario autenticado como evaluador.
     */
    public function store(StoreReviewRequest $request): JsonResponse
    {
        $review = Review::create([
            ...$request->validated(),
            'reviewer_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => __('messages.reviews.created'),
            'data'    => $review->load(['project:id,title', 'reviewer:id,name,last_name']),
        ], 201);
    }

    /**
     * Muestra el detalle de una reseña específica.
     */
    public function show(Review $review): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $review->load(['project:id,title', 'reviewer:id,name,last_name']),
        ]);
    }
}
