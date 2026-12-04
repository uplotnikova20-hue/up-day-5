<?php
namespace App\Http\Controllers;
use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request)
    {
        Review::create([
            'user_id' => session('user_id'),
            'booking_id' => $request->booking_id,
            'text' => $request->text,
            'rating' => $request->rating,
        ]);
        return back()->with('success', 'Отзыв добавлен!');
    }
}