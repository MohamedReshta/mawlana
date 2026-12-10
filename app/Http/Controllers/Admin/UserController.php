<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,cashier',
        ]);
        $user = User::create($validated);
        ActivityLog::log('user_created', User::class, $user->id, "إضافة موظف: {$user->name}");
        return redirect()->route('admin.users.index')->with('success', 'تم إضافة الموظف بنجاح');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:admin,cashier',
        ]);
        if (empty($validated['password'])) {
            unset($validated['password']);
        }
        $user->update($validated);
        ActivityLog::log('user_updated', User::class, $user->id, "تعديل موظف: {$user->name}");
        return redirect()->route('admin.users.index')->with('success', 'تم تحديث الموظف بنجاح');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك');
        }
        ActivityLog::log('user_deleted', User::class, $user->id, "حذف موظف: {$user->name}");
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'تم حذف الموظف بنجاح');
    }
}
