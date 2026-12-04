<?php
namespace App\Http\Controllers;
use App\Models\Booking;
use App\Http\Requests\UpdateStatusRequest;

class AdminController extends Controller
{
    public function index()
    {
        if (session('user_role') !== 'admin') abort(403);
        $bookings = Booking::with(['user', 'room'])->get();
        return view('admin.index', compact('bookings'));
    }

    public function updateStatus(UpdateStatusRequest $request, $id)
    {
        if (session('user_role') !== 'admin') abort(403);
        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();
        return back()->with('success', 'Статус заявки обновлён');
    }
}