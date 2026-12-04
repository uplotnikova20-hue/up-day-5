<?php
namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\Room;
use App\Http\Requests\StoreBookingRequest;

class BookingController extends Controller
{
    public function create()
    {
        $rooms = Room::all();
        return view('bookings.create', compact('rooms'));
    }

    public function store(StoreBookingRequest $request)
    {
        Booking::create([
            'user_id' => session('user_id'),
            'room_id' => $request->room_id,
            'start_date'=> $request->start_date,
            'payment_method' => $request->payment_method,
            'status' => 'new',
        ]);
        return redirect()->route('dashboard')->with('success', 'Заявка на бронирование успешно отправлена!');
    }
}