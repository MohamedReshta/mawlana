<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAccessController extends Controller
{
    public function verify(Request $request)
    {
        $data = $request->validate([
            'pin' => 'required|string|size:4',
        ]);

        $pinHash = config('security.admin_pages_pin_hash');
        if (! $pinHash) {
            abort(503, 'Admin page PIN is not configured.');
        }

        $intended = $request->session()->pull('admin_pages_pin_intended', route('admin.dashboard'));
        if (! is_string($intended) || ! str_starts_with($intended, '/admin') || str_starts_with($intended, '//')) {
            $intended = route('admin.dashboard');
        }

        if (! Hash::check($data['pin'], $pinHash)) {
            return redirect()->to($intended)
                ->withErrors(['pin' => 'الرقم السري غير صحيح. حاول مرة أخرى.']);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_pages_pin_user_id', $request->user()->id);

        return redirect()->to($intended);
    }
}
