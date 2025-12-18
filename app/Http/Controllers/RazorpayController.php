<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Complaint;
use Session;

class RazorpayController extends Controller
{
    public function initiatePayment(Request $request)
    {
        $request->validate([
            'employee_name' => 'required',
            'father_name' => 'required',
            'surname' => 'required',
        ]);

        $data = $request->only(['employee_name', 'father_name', 'surname']);
        session($data); // Store for post-payment search

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $orderData = [
            'receipt' => uniqid(),
            'amount' => 10000, // ₹1 in paise add 00 for 100
            'currency' => 'INR',
        ];

        $order = $api->order->create($orderData);

        return view('payment.checkout', [
            'order' => $order,
            'key' => env('RAZORPAY_KEY')
        ]);
    }

    public function paymentSuccess(Request $request)
    {
        // Now search complaints
        $employee_name = session('employee_name');
        $father_name = session('father_name');
        $surname = session('surname');

        $complaints = \App\Models\Complaint::where([
            ['employee_name', $employee_name],
            ['father_name', $father_name],
            ['surname', $surname],
        ])->get();

        return view('Frontend.pages.Company.complaints.search', compact('complaints'));
    }

    public function showSearchForm (Request $request)
    {
        $request->validate([
            'employee_name' => 'required|string',
            'father_name' => 'required|string',
            'surname' => 'required|string',
        ]);

        $employee_name = $request->input('employee_name');
        $father_name = $request->input('father_name');
        $surname = $request->input('surname');

        // Employee search query
        $complaints = Complaint::where('employee_name', 'LIKE', "%$employee_name%")
                                ->where('father_name', 'LIKE', "%$father_name%")
                                ->where('surname', 'LIKE', "%$surname%")
                                ->get();

        if ($complaints->isEmpty()) {
            // return back()->with('error', 'No complaints found for this employee.');
            return view('Frontend.pages.Company.complaints.search', [
                'complaints' => $complaints,
                'error' => 'No past complaints registered against this employee.'
            ]);
        }

        return view('Frontend.pages.Company.complaints.search', compact('complaints'));
    }

}
