<?php
namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        $bookings = Booking::with('room')->where('user_id', $userId)->get();
        $reviews = Review::with('booking.room')->where('user_id', $userId)->get();
        return view('dashboard.index', compact('bookings', 'reviews'));
    }
}