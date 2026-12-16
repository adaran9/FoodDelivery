<?php

namespace App\Services;

use App\Interfaces\IReviewService;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReviewService implements IReviewService
{
    public function storeReview(array $data): void
    {
        // new reviews start unapproved (status column default) until an admin approves them
        Review::insert([
            'client_id' => $data['client_id'],
            'user_id' => Auth::id(),
            'comment' => $data['comment'],
            'rating' => $data['rating'] ?? null,
            'created_at' => Carbon::now(),
        ]);
    }

    public function getPendingReviews()
    {
        return Review::where('status', 0)->orderBy('id', 'desc')->get();
    }

    public function getApprovedReviews()
    {
        return Review::where('status', 1)->orderBy('id', 'desc')->get();
    }

    public function changeStatus(int $reviewId, $status): void
    {
        $review = Review::findOrFail($reviewId);
        $review->status = $status;
        $review->save();
    }

    public function getClientReviews(int $clientId)
    {
        return Review::where('status', 1)->where('client_id', $clientId)->orderBy('id', 'desc')->get();
    }
}
