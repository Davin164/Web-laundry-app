<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Package, TrackingHistory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class BookingController extends Controller {

    public function index() {
        $bookings = Booking::with('package')
            ->where('user_id', Auth::id())
            ->latest()->paginate(10);
        return view('user.bookings.index', compact('bookings'));
    }

    public function create() {
        $packages = Package::where('is_active', true)->get();
        return view('user.bookings.create', compact('packages'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'package_id'     => 'required|exists:packages,id',
            'weight'         => 'nullable|numeric|min:0.1',
            'quantity'       => 'nullable|integer|min:1',
            'notes'          => 'nullable|string',
            'pickup_address' => 'required|string',
            'pickup_date'    => 'required|date|after_or_equal:today',
        ]);

        $package = Package::findOrFail($data['package_id']);

        // Tentukan qty berdasarkan tipe paket
        if ($package->type === 'satuan') {
            $qty = $data['quantity'] ?? 1;
        } else {
            $qty = $data['weight'] ?? 1;
        }

        $data['user_id']          = Auth::id();
        $data['total_price']      = $package->price * $qty;
        $data['booking_code']     = Booking::generateCode();
        $data['status']           = 'pending';
        $data['estimated_finish'] = now()->addDays($package->estimated_days)->toDateString();

        $booking = Booking::create($data);

        TrackingHistory::create([
            'booking_id'  => $booking->id,
            'status'      => 'pending',
            'description' => 'Booking berhasil dibuat. Menunggu konfirmasi admin.',
            'updated_by'  => Auth::id(),
        ]);

        return redirect()->route('user.bookings.show', $booking)
            ->with('success', 'Booking berhasil! Kode: '.$booking->booking_code);
    }

    public function show(Booking $booking) {
        if ($booking->user_id !== Auth::id()) abort(403);
        $booking->load(['package', 'trackingHistories.updatedBy']);
        return view('user.bookings.show', compact('booking'));
    }

    public function destroy(Booking $booking) {
        if ($booking->user_id !== Auth::id()) abort(403);
        if ($booking->status !== 'pending')
            return back()->with('error', 'Booking yang sudah diproses tidak bisa dibatalkan.');
        $booking->update(['status' => 'cancelled']);
        TrackingHistory::create([
            'booking_id'  => $booking->id,
            'status'      => 'cancelled',
            'description' => 'Booking dibatalkan oleh user.',
            'updated_by'  => Auth::id(),
        ]);
        return redirect()->route('user.bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }
}
