<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller {

    public function index() {
        $users = User::withCount('bookings')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user) {
        $user->load(['bookings.package']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user) {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user) {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,'.$user->id,
            'phone'   => 'nullable|string',
            'address' => 'nullable|string',
            'role'    => 'required|in:admin,user',
            'password'=> 'nullable|min:8|confirmed',
        ]);
        if (!empty($data['password']))
            $data['password'] = Hash::make($data['password']);
        else
            unset($data['password']);

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user) {
        if ($user->id === Auth::id())
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
