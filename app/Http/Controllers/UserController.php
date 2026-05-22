<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::orderBy('role')->orderBy('name');
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qb) use ($q) {
                $qb->where('name','like',"%$q%")->orWhere('email','like',"%$q%");
            });
        }
        if ($request->filled('role')) $query->where('role', $request->role);
        $users = $query->paginate(15)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:expert,viewer', // admin roli berib bo'lmaydi
            'locale'   => 'required|in:uz,ru,en',
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('users.index')
            ->with('success', __('messages.user_created'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();

        // Admin o'z rolini o'zgartira olmaydi
        if ($user->id === $currentUser->id) {
            return back()->withErrors(['role' => __('messages.cannot_change_own_role')]);
        }

        // Boshqa birovni admin qilib bo'lmaydi
        if ($request->input('role') === 'admin') {
            return back()->withErrors(['role' => __('messages.cannot_assign_admin_role')]);
        }

        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'role'   => 'required|in:expert,viewer', // faqat expert yoki viewer
            'locale' => 'required|in:uz,ru,en',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('users.index')
            ->with('success', __('messages.user_updated'));
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => __('messages.cannot_delete_self')]);
        }
        if ($user->isAdmin()) {
            return back()->withErrors(['error' => __('messages.cannot_delete_admin')]);
        }
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', __('messages.user_deleted'));
    }

    public function toggle(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => __('messages.cannot_block_self')]);
        }
        if ($user->isAdmin()) {
            return back()->withErrors(['error' => __('messages.cannot_block_admin')]);
        }
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', __('messages.user_status_updated'));
    }
}