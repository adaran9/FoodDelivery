<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Interfaces\IReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    private IReviewService $reviewService;

    public function __construct(IReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function StoreReview(ReviewRequest $request)
    {
        $data = $request->validated();
        $this->reviewService->storeReview($data);

        $previousUrl = $request->headers->get('referer');
        $redirectUrl = ($previousUrl ?: route('res.details', ['id' => $data['client_id']])) . '#pills-reviews';

        return redirect()->to($redirectUrl)->with([
            'message' => 'Review Will Approlve By Admin',
            'alert-type' => 'success',
        ]);
    }

    public function AdminPendingReview()
    {
        $pedingReview = $this->reviewService->getPendingReviews();
        return view('admin.backend.review.view_pending_review', compact('pedingReview'));
    }

    public function AdminApproveReview()
    {
        $approveReview = $this->reviewService->getApprovedReviews();
        return view('admin.backend.review.view_approve_review', compact('approveReview'));
    }

    public function ReviewChangeStatus(Request $request)
    {
        $this->reviewService->changeStatus((int) $request->review_id, $request->status);
        return response()->json(['success' => 'Status Change Successfully']);
    }

    public function ClientAllReviews()
    {
        $allreviews = $this->reviewService->getClientReviews(Auth::guard('client')->id());
        return view('client.backend.review.view_all_review', compact('allreviews'));
    }
}
