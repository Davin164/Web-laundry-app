<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Package, User, TrackingHistory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller {

    public function index(Request $request) {
        $query = Booking::with(['user', 'package'])->latest();

        if ($request->filled('status'))
            $query->where('status', $request->status);
        if ($request->filled('search'))
            $query->where('booking_code', 'like', '%'.$request->search.'%')
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', '%'.$request->search.'%'));

        $bookings = $query->paginate(10)->withQueryString();
        $statuses = array_keys(Booking::$statusLabels);
        return view('admin.bookings.index', compact('bookings', 'statuses'));
    }

    public function create() {
        $users    = User::where('role', 'user')->get();
        $packages = Package::where('is_active', true)->get();
        return view('admin.bookings.create', compact('users', 'packages'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'user_id'        => 'required|exists:users,id',
            'package_id'     => 'required|exists:packages,id',
            'weight'         => 'nullable|numeric|min:0.1',
            'quantity'       => 'nullable|integer|min:1',
            'notes'          => 'nullable|string',
            'pickup_address' => 'nullable|string',
            'pickup_date'    => 'nullable|date',
        ]);

        $package = Package::findOrFail($data['package_id']);
        $qty = $package->type === 'kiloan' ? ($data['weight'] ?? 1) : ($data['quantity'] ?? 1);
        $data['total_price']     = $package->price * $qty;
        $data['booking_code']    = Booking::generateCode();
        $data['status']          = 'pending';
        $data['estimated_finish'] = now()->addDays($package->estimated_days)->toDateString();

        $booking = Booking::create($data);

        TrackingHistory::create([
            'booking_id'  => $booking->id,
            'status'      => 'pending',
            'description' => 'Booking dibuat oleh admin.',
            'updated_by'  => Auth::id(),
        ]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking berhasil dibuat.');
    }

    public function show(Booking $booking) {
        $booking->load(['user', 'package', 'trackingHistories.updatedBy']);
        $statuses = array_keys(Booking::$statusLabels);
        return view('admin.bookings.show', compact('booking', 'statuses'));
    }

    public function edit(Booking $booking) {
        $users    = User::where('role', 'user')->get();
        $packages = Package::where('is_active', true)->get();
        return view('admin.bookings.edit', compact('booking', 'users', 'packages'));
    }

    public function update(Request $request, Booking $booking) {
        $data = $request->validate([
            'status'      => 'required|in:' . implode(',', array_keys(Booking::$statusLabels)),
            'admin_notes' => 'nullable|string',
            'finished_at' => 'nullable|date',
            'weight'      => 'nullable|numeric|min:0.1', // Tambahkan validasi berat jika admin ingin update berat
        ]);

        $oldStatus = $booking->status;

        // LOGIKA PERBAIKAN: Hitung ulang total price jika ada berat yang diinput atau perbarui dari berat lama
        $weight = $request->input('weight', $booking->weight);
        if ($booking->package->type === 'kiloan' && $weight) {
            $data['total_price'] = $booking->package->price * $weight;
            $data['weight'] = $weight;
        }

        $booking->update($data);

        // Buat history tracking jika status berubah
        if ($oldStatus !== $data['status']) {
            TrackingHistory::create([
                'booking_id'  => $booking->id,
                'status'      => $data['status'],
                'description' => $request->input('tracking_note', Booking::$statusLabels[$data['status']]['label']),
                'updated_by'  => Auth::id(),
            ]);
        }

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking & Kalkulasi Biaya berhasil diupdate.');
    }

    public function destroy(Booking $booking) {
        $booking->trackingHistories()->delete();
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dihapus.');
    }
}
