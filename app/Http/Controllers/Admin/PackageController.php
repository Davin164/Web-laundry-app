<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller {

    public function index() {
        $packages = Package::latest()->paginate(10);
        return view('admin.packages.index', compact('packages'));
    }

    public function create() {
        return view('admin.packages.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'type'           => 'required|in:kiloan,satuan,express',
            'price'          => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'is_active'      => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        Package::create($data);
        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Package $package) {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package) {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'type'           => 'required|in:kiloan,satuan,express',
            'price'          => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'is_active'      => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $package->update($data);
        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil diupdate.');
    }

    public function destroy(Package $package) {
        if ($package->bookings()->exists()) {
            return back()->with('error', 'Paket tidak bisa dihapus karena sudah ada booking.');
        }
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil dihapus.');
    }
}
