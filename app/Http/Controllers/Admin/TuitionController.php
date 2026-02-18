<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tuition;
use App\Models\TuitionFee;

class TuitionController extends Controller
{
    // Display all tuition records (paginated) along with fee structures
    public function index()
    {
        $tuitions = Tuition::latest()->paginate(10);
        $feeStructures = TuitionFee::all();

        $statuses = Tuition::$statusOptions;
        $paymentMethods = Tuition::$paymentMethodOptions;
        $approvalStatuses = Tuition::$approvalStatusOptions;

        return view('admin.tuitions.index', compact(
            'tuitions',
            'feeStructures',
            'statuses',
            'paymentMethods',
            'approvalStatuses'
        ));
    }

    // Show form to create new tuition
    public function create()
    {
        return view('admin.tuitions.create');
    }

    // Store new tuition record
    public function store(Request $request)
    {
        $request->validate([
            'student_name'    => 'required|string|max:255',
            'amount'          => 'required|numeric',
            'status'          => 'required|string|in:paid,partial,unpaid',
            'payment_method'  => 'required|string|in:gcash,bank_transfer,cash',
            'approval_status' => 'required|string|in:pending,approved,rejected',
        ]);

        Tuition::create($request->only([
            'student_name', 'amount', 'status', 'payment_method', 'approval_status'
        ]));

        return redirect()->route('admin.tuitions.index')
                         ->with('success', 'Tuition record saved successfully.');
    }

    // Show form to edit a TuitionFee
    // Show form to edit a TuitionFee
    public function edit($id)
    {
        $fee = TuitionFee::findOrFail($id);
        return view('admin.tuitions.edit', compact('fee'));
    }

    // Update a TuitionFee
public function update(Request $request, $id)
    {
        // 1. Validate the incoming data
        $validated = $request->validate([
            'grade_level' => 'required',
            'tuition_fee' => 'required|numeric',
            'misc'        => 'required|array',
        ]);

        // 2. Find the record
        $fee = TuitionFee::findOrFail($id);

        // 3. Calculate the total for the misc_total column
        $miscTotal = array_sum($request->misc);

        // 4. Update the record
        $fee->update([
            'grade_level' => $request->grade_level,
            'tuition_fee' => $request->tuition_fee,
            'misc_total'  => $miscTotal,
            'breakdown'   => $request->misc, // This saves as JSON automatically
        ]);

        // 5. Redirect back with success message
        return redirect()->route('admin.tuitions.index')
                         ->with('success', "Grade {$request->grade_level} fees updated!");
    

                         
}    

public function storeFee(Request $request)
{
    // Validate only the fields present in your "Add New Grade Fee" modal
    $request->validate([
        'grade_level' => 'required|unique:tuition_fees,grade_level',
        'tuition_fee' => 'required|numeric',
        'misc'        => 'required|array',
    ]);

    $miscTotal = array_sum($request->misc);

    \App\Models\TuitionFee::create([
        'grade_level' => $request->grade_level,
        'tuition_fee' => $request->tuition_fee,
        'misc_total'  => $miscTotal,
        'breakdown'   => $request->misc, // This saves as JSON
    ]);

    return redirect()->back()->with('success', "Grade {$request->grade_level} configuration added!");
}
// Delete tuition record
    public function destroy($id)
    {
        $tuition = Tuition::findOrFail($id);
        $tuition->delete();

        return redirect()->route('admin.tuitions.index')
                         ->with('success', 'Tuition record deleted successfully.');
    }

    // Approve tuition
    public function approve(Tuition $tuition)
    {
        $tuition->update(['approval_status' => 'approved']);

        return redirect()->back()->with('success', 'Tuition approved.');
    }

    // Reject tuition
    public function reject(Tuition $tuition)
    {
        $tuition->update(['approval_status' => 'rejected']);

        return redirect()->back()->with('success', 'Tuition rejected.');
    }
}
