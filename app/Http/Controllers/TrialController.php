<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TrialController extends Controller
{
    public function start(Request $request, Organization $org)
    {
        $days = 7; // or 14 - configurable
        $org->update([
            'subscription_status' => 'trial',
            'trial_ends_at' => Carbon::now()->addDays($days),
        ]);

        return back()->with('status', "Trial started ({$days} days).");
    }
}