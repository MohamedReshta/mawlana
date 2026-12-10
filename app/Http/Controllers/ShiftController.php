<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function open()
    {
        $existing = Shift::findOpenFor();
        if ($existing) {
            return response()->json(['shift' => $existing, 'already_open' => true]);
        }

        $shift = Shift::openFor(logMessage: 'فتح شيفت');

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

        return response()->json([
            'success' => true,
            'message' => 'تم إغلاق الشيفت بنجاح',
            'redirect' => route('login'),
        ]);
    }

    public function current()
    {
        return response()->json(['shift' => Shift::findOpenFor()]);
    }
}
