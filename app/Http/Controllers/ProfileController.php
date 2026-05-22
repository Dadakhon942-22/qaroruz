<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Criteria;

class ProfileController extends Controller
{
    public function edit()
    {
        $user     = Auth::user();
        $criteria = Criteria::where('is_active', true)->get();
        return view('profile.edit', compact('user', 'criteria'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name'   => 'required|string|max:255',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'current_password' => 'required',
                'password'         => 'required|min:8|confirmed',
            ]);
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => __('messages.wrong_current_password')]);
            }
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return back()->with('success', __('messages.profile_updated'));
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        // Admin o'z profilini o'chira olmaydi
        if ($user->isAdmin()) {
            return back()->withErrors(['error' => __('messages.admin_cannot_delete_self')]);
        }

        // Parol tasdiqlash
        $request->validate([
            'confirm_password' => 'required',
        ]);

        if (!Hash::check($request->confirm_password, $user->password)) {
            return back()->withErrors(['confirm_password' => __('messages.wrong_current_password')]);
        }

        // Logout, keyin o'chirish
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect()->route('login')
            ->with('success', __('messages.account_deleted'));
    }

    public function saveWeights(Request $request)
    {
        $request->validate(['weights' => 'required|array']);
        session(['viewer_weights' => $request->weights]);
        return back()->with('success', __('messages.weights_saved'));
    }
}