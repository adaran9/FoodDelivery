<?php

namespace App\Interfaces;

interface IReviewService
{
    public function storeReview(array $data): void;

    public function getPendingReviews();

    public function getApprovedReviews();

    public function changeStatus(int $reviewId, $status): void;

    public function getClientReviews(int $clientId);
}
