<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    public function showPayment(Organization $organization)
    {
        return view('landing.payment', compact('organization'));
    }

    public function submitPayment(Request $request, Organization $organization)
    {
        $request->validate([
            'gcash_reference' => 'required|string|max:100',
            'receipt' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        try {
            $path = null;
            if ($request->hasFile('receipt')) {
                $path = $request->file('receipt')->store('gcash_receipts', 'public');
            }

            $organization->update([
                'gcash_reference' => $request->gcash_reference,
                'gcash_receipt_path' => $path,
                'subscription_status' => 'active',
                'trial_ends_at' => null,
            ]);

            return redirect()->route('login')->with('status', 'Payment successful! You can now log in and use your account.');
        } catch (\Throwable $e) {
            Log::error('Payment submit failed: ' . $e->getMessage());
            return back()->withErrors(['payment' => 'Failed to record payment. Please try again.'])->withInput();
        }
    }
}


