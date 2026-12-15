<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Booking;
use App\Models\Message;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function contact()
    {
        $hotels = Hotel::orderBy('name')->get();

        return view('pages.contact', compact('hotels'));
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'name' => 'required|string|max:255',
            'arrival' => 'required|date|after_or_equal:today',
            'departure' => 'required|date|after:arrival',
            'adults' => 'required|integer|min:0',
            'children' => 'required|integer|min:0',
            'phone' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'activity' => 'nullable|string|max:255',
        ]);

        Booking::create([
            'hotel_id' => $validated['hotel_id'],
            'customer_name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'check_in' => $validated['arrival'],
            'check_out' => $validated['departure'],
            'guests' => $validated['adults'] + $validated['children'],
            'special_requests' => $validated['activity'] ?? null,
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Your booking request has been submitted!');
    }

    public function storeMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Message::create($validated);

        return redirect()
            ->route('contact')
            ->with('message_success', 'Your message has been sent successfully!');
    }
}
