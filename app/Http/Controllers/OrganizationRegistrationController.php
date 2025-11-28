<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class OrganizationRegistrationController extends Controller
{
    /**
     * Show the organization registration form
     */
    public function showRegistrationForm()
    {
        return view('landing.register');
    }

    /**
     * Handle organization registration
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Organization Information
            'organization_name' => 'required|string|max:255',
            'organization_type' => 'required|string|in:School,Company,NGO,Government,Other',
            'address' => 'required|string|max:255',
            'city_province' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            
            // Primary Contact Person
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:20',
            
            // Account Credentials (username is the email used for login)
            'username' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            
            // Plan Selection
            'subscription_type' => 'required|in:monthly,yearly',
            'payment_method' => 'required|in:gcash',
            
            // Optional
            'expected_users' => 'nullable|integer|min:1',
            'additional_notes' => 'nullable|string|max:1000',
            'start_trial' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create organization with trial or pending payment
            $trial = $request->boolean('start_trial', true);
            $organization = Organization::create([
                'name' => $request->organization_name,
                'organization_type' => $request->organization_type,
                'address' => $request->address,
                'city_province' => $request->city_province,
                'contact_number' => $request->contact_number,
                'subscription_type' => $request->subscription_type,
                'subscription_status' => $trial ? 'trial' : 'past_due',
                'trial_ends_at' => $trial ? now()->addDays(15) : null,
            ]);

            // Split contact name into first and last name
            $nameParts = explode(' ', trim($request->contact_name), 2);
            $firstName = $nameParts[0] ?? $request->contact_name;
            $lastName = $nameParts[1] ?? '';

            // Create the primary contact user (as tenant/admin for the organization)
            // Use username field as email for login
            $userEmail = $request->username ?? $request->contact_email;
            
            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $userEmail, // Use username (email) for login
                'phone_number' => $request->contact_phone,
                'password' => Hash::make($request->password),
                'organization_id' => $organization->id,
                'role' => 'tenant', // Organization admin/tenant role
                'UserTypeID' => 2, // Tenant role ID
                'email_verified_at' => now(), // Auto-verify for now, or send verification email
            ]);

            // If trial, log in and go to dashboard. If pay-now, go to payment page.
            if ($trial) {
                auth()->login($user);
                return redirect()->route('tenant.dashboard')
                    ->with('success', 'Organization registered! Your 15-day free trial has started.');
            }

            // Not trial: redirect to payment confirmation
            return redirect()->route('subscription.payment', ['organization' => $organization->id])
                ->with('success', 'Organization created. Please complete GCash payment to activate your subscription.');
                
        } catch (\Exception $e) {
            Log::error('Organization registration failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again or contact support.')
                ->withInput();
        }
    }
}

