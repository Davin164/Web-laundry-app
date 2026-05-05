<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller {

    public function index() {
        $bookings = Booking::where('user_id', Auth::id())->latest()->get();
        return view('user.tracking.index', compact('bookings'));
    }

    public function show(Request $request) {
        $booking = null;
        if ($request->filled('code')) {
            $booking = Booking::with(['package', 'trackingHistories.updatedBy'])
                ->where('booking_code', $request->code)
                ->where('user_id', Auth::id())
                ->first();
        }
        return view('user.tracking.show', compact('booking'));
    }
}
