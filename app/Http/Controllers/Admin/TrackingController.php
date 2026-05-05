<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, TrackingHistory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class TrackingController extends Controller {

    public function index(Request $request) {
        $query = Booking::with(['user', 'package', 'trackingHistories'])->latest();
        if ($request->filled('search'))
            $query->where('booking_code', 'like', '%'.$request->search.'%');
        $bookings = $query->paginate(10)->withQueryString();
        return view('admin.tracking.index', compact('bookings'));
    }

    public function update(Request $request, Booking $booking) {
        $data = $request->validate([
            'status'      => 'required|in:' . implode(',', array_keys(Booking::$statusLabels)),
            'description' => 'nullable|string',
        ]);

        $booking->update(['status' => $data['status']]);

        TrackingHistory::create([
            'booking_id'  => $booking->id,
            'status'      => $data['status'],
            'description' => $data['description'] ?? Booking::$statusLabels[$data['status']]['label'],
            'updated_by'  => Auth::id(),
        ]);

        return back()->with('success', 'Status tracking berhasil diupdate.');
    }
}
