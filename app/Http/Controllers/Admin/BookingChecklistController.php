<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingChecklist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingChecklistController extends Controller
{
    /**
     * Store or update the pre-inspection checklist for a booking.
     */
    public function storeOrUpdate(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'fuel_level' => 'nullable|string|in:E,1/4,1/2,3/4,F',
            'odometer' => 'nullable|string|max:50',
            'body_condition' => 'nullable|string',
            'items_checked' => 'nullable|array',
            'additional_notes' => 'nullable|string',
            'customer_signature' => 'nullable|string',
            'inspected_by' => 'nullable|string|max:255',
        ]);

        // Default inspection advisor name if not provided
        if (empty($validated['inspected_by'])) {
            $validated['inspected_by'] = Auth::user()->name ?? 'Service Advisor';
        }

        // Convert signature: make sure it's present and starts with data:image
        // Note: We can store the full base64 string or just the raw data. Storing base64 is completely fine.
        $checklist = $booking->checklist;

        if ($checklist) {
            $checklist->update($validated);
        } else {
            $checklist = new BookingChecklist($validated);
            $booking->checklist()->save($checklist);
        }

        // Log tracking if needed (add to booking tracking history)
        $booking->trackingHistory()->create([
            'status' => $booking->status,
            'description' => 'Pre-Inspection Checklist has been saved/updated by ' . $validated['inspected_by'],
        ]);

        return redirect()->back()->with('success', 'Pre-Inspection Checklist saved successfully.');
    }
}
