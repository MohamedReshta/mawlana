<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftController extends Controller
{
    public function open(Request $request)
    {
        $existing = Shift::findOpenFor();
        if ($existing) {
            return response()->json(['shift' => $existing, 'already_open' => true]);
        }

        $validated = $request->validate([
            'opening_balance' => 'required|numeric|min:0',
        ], [
            'opening_balance.required' => 'الرصيد الافتتاحي مطلوب',
            'opening_balance.numeric' => 'الرصيد الافتتاحي يجب أن يكون رقماً',
            'opening_balance.min' => 'الرصيد الافتتاحي لا يمكن أن يكون سالباً',
        ]);

        $shift = Shift::openFor(
            logMessage: 'فتح شيفت',
            openingBalance: (float) $validated['opening_balance']
        );

        return response()->json(['shift' => $shift]);
    }

    public function getOpenShiftDetails()
    {
        $shift = Shift::findOpenFor();
        if (!$shift) {
            return response()->json(['error' => 'لا يوجد شيفت مفتوح'], 400);
        }

        $summary = $shift->financialSummary();

        return response()->json([
            'shift_id' => $shift->id,
            'opened_at' => $shift->opened_at->format('Y-m-d H:i:s'),
            'opening_balance' => (float) $shift->opening_balance,
            ...$summary,
        ]);
    }

    public function close(Request $request)
    {
        $shift = Shift::findOpenFor();
        if (!$shift) {
            return response()->json(['error' => 'لا يوجد شيفت مفتوح'], 400);
        }

        $validated = $request->validate([
            'actual_cash' => 'required|numeric|min:0',
        ], [
            'actual_cash.required' => 'الرصيد الفعلي مطلوب',
            'actual_cash.numeric' => 'الرصيد الفعلي يجب أن يكون رقماً',
            'actual_cash.min' => 'الرصيد الفعلي لا يمكن أن يكون سالباً',
        ]);

        $actualCash = (float) $validated['actual_cash'];
        $summary = $shift->financialSummary();
        $shift->closeWithActualCash($actualCash);

        ActivityLog::log(
            'shift_closed',
            Shift::class,
            $shift->id,
            "إغلاق شيفت - المبيعات: {$summary['total_sales']} - العجز/الزيادة: " . ($actualCash - $summary['expected_cash'])
        );

        $response = [
            'success' => true,
            'message' => 'تم إغلاق الشيفت بنجاح',
        ];

        if (Auth::user()->isCashier()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $response['redirect'] = route('login');
            $response['logout'] = true;
        } else {
            $response['redirect'] = route('pos.index');
            $response['logout'] = false;
        }

        return response()->json($response);
    }

    public function current()
    {
        return response()->json([
            'shift' => Shift::findOpenFor(),
            'suggested_opening_balance' => Shift::suggestedOpeningBalance(),
        ]);
    }
}
