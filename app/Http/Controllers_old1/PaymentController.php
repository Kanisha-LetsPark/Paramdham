<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\EventSetting;
use App\Models\Accomodation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\PaymentsExport;
use Maatwebsite\Excel\Facades\Excel;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accommodations = Accomodation::with([
            'payments' => function($query) {
                $query->latest()->limit(1);
            },
            'eventSetting'
        ])->get();

        return view('payments.index', compact('accommodations'));
    }

    /**
     * Show the form for creating a new resource or editing existing (refund).
     */
    public function create(Request $request)
    {
        $events = EventSetting::all();

        $payment = $request->payment_id ? Payment::find($request->payment_id) : null;
        $customer = $request->customer_id ? Accomodation::find($request->customer_id) : ($payment->customer ?? null);

        return view('payments.create', compact('events', 'customer', 'payment'));
    }

    /**
     * Store a newly created payment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:accomodations,id',
            'event_id' => 'required',
            'amount' => 'required|numeric',
            'date_of_payment' => 'required|date',
            'mode_of_payment' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,docx|max:2048',
            'status' => 'required|string',
        ]);

        $filePath = $request->hasFile('attachment') 
                    ? $request->file('attachment')->store('attachments', 'public') 
                    : null;

        Payment::create([
            'customer_id' => $request->customer_id,
            'event_id' => $request->event_id,
            'amount' => $request->amount,
            'date_of_payment' => $request->date_of_payment,
            'mode_of_payment' => $request->mode_of_payment,
            'attachment' => $filePath,
            'status' => $request->status,
        ]);

        return redirect()->route('payments.index')->with('suc', 'Payment saved successfully.');
    }

    public function show($id)
    {
        $payment = Payment::findOrFail($id);
        return view('payments.show', compact('payment'));
    }

    /**
     * Show the form for editing an existing payment (refund mode).
     */
    public function edit(Payment $payment)
    {
        $events = EventSetting::all();
        $customer = $payment->customer; // assuming relation exists

        return view('payments.create', compact('payment', 'events', 'customer'));
    }

    /**
     * Update an existing payment (refund mode: only status, mode, attachment).
     */
    public function update(Request $request, Payment $payment)
    {
        // In refund/edit mode, only allow editing status, mode_of_payment, and attachment
        $rules = [
            'mode_of_payment' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,docx|max:2048',
            'status' => 'required|string',
        ];

        $validated = $request->validate($rules);

        if ($request->hasFile('attachment')) {
            if ($payment->attachment) {
                Storage::disk('public')->delete($payment->attachment);
            }
            $validated['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $payment->update($validated);

        return redirect()->route('payments.index')->with('suc', 'Payment updated successfully.');
    }

    /**
     * Delete a payment.
     */
    public function destroy(Payment $payment)
    {
        if ($payment->attachment) {
            Storage::disk('public')->delete($payment->attachment);
        }

        $payment->delete();

        return redirect()->route('payments.index')->with('suc', 'Payment deleted successfully.');
    }

    public function exportPayments(Request $request)
    {
        $query = Payment::with(['event','accomodation']); 

        if ($request->start) {
            $query->where('date_of_payment', '>=', $request->start);
        }
        if ($request->end) {
            $query->where('date_of_payment', '<=', $request->end);
        }

        $payments = $query->get();

        return \Excel::download(new PaymentsExport($payments), 'payments.xlsx');
    }
}
