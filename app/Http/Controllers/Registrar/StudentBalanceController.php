<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Tuition;
use Illuminate\Support\Facades\DB;

class StudentBalanceController extends Controller
{
    public function index()
    {
        // Total required tuition per student
        $requiredTuition = 20000; // change this to your real tuition amount

        $students = Tuition::select(
                'studentNumber',
                'name',
                DB::raw('SUM(CASE WHEN status = "approved" THEN amount ELSE 0 END) as total_paid')
            )
            ->groupBy('studentNumber', 'name')
            ->get()
            ->map(function ($student) use ($requiredTuition) {
                $student->total_tuition = $requiredTuition;
                $student->balance = $requiredTuition - $student->total_paid;
                $student->payment_status = $student->balance <= 0 ? 'Fully Paid' : 'With Balance';
                return $student;
            });

        return view('registrar.tuitions.balance', compact('students'));
    }
}
