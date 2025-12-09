<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create($tourSlug)
    {
        $tour = Tour::where('slug', $tourSlug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('bookings.create', compact('tour'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string',
            'number_of_participants' => 'required|integer|min:1',
            'booking_date' => 'required|date|after:today',
            'special_requests' => 'nullable|string',
        ]);

        $tour = Tour::findOrFail($validated['tour_id']);
        $validated['total_price'] = $tour->price * $validated['number_of_participants'];
        $validated['status'] = 'pending';
        $validated['payment_status'] = 'unpaid';

        $booking = Booking::create($validated);

        return redirect()->route('bookings.show', $booking->id)
            ->with('success', 'Your booking has been submitted successfully!');
    }

    public function show($id)
    {
        $booking = Booking::with('tour')->findOrFail($id);
        return view('bookings.show', compact('booking'));
    }
}
