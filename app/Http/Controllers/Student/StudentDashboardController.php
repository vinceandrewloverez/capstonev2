<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Tuition;
use App\Models\Payment;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Get total tuition
        $totalTuition = Tuition::where('studentNumber', $user->id)->sum('amount');

        // Get total approved payments only
        $totalPaid = Payment::where('studentNumber', $user->id)
                            ->where('status', 'approved')
                            ->sum('amount');

        // Compute balance
        $balance = $totalTuition - $totalPaid;

        // Get payment history
        $payments = Payment::where('studentNumber', $user->id)
                            ->latest()
                            ->get();

        return view('student.tuitions.index', compact(
            'user',
            'totalTuition',
            'totalPaid',
            'balance',
            'payments'
        ));
    }
}
