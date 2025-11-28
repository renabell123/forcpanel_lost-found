<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function showForm(Organization $org)
    {
        // example prices; move to config or DB
        $prices = ['monthly' => 500.00, 'yearly' => 5000.00];
        return view('landing.payment', [
            'org' => $org,
            'prices' => $prices,
            'qrPath' => asset('images/gcash_qr.png'), // store organization's QR in public/images
        ]);
    }

    public function submit(Request $request, Organization $org)
    {
        $data = $request->validate([
            'plan' => 'nullable|in:monthly,yearly',
            'amount' => 'required|numeric|min:0',
            'screenshot' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $path = $request->file('screenshot')->storePublicly('payments', 'public');

        $payment = Payment::create([
            'organization_id' => $org->id,
            'plan' => $data['plan'],
            'amount' => $data['amount'],
            'screenshot_path' => $path,
            'status' => 'pending',
        ]);

        // mark organization as pending verification so admin knows to review
        $org->update(['subscription_status' => 'pending_verification', 'subscription_plan' => $data['plan']]);

        return redirect()->route('org.payment.show', $org)->with('status', 'Payment submitted. Awaiting admin verification.');
    }
}