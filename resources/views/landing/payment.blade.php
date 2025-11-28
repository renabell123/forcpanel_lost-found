<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Payment - FoundU</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white shadow-xl rounded-xl w-full max-w-2xl p-8">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-900">Complete Your Subscription</h1>
            <p class="text-gray-600">Organization: <span class="font-semibold">{{ $organization->name }}</span></p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                <p class="text-red-800 font-semibold mb-1">Payment Error</p>
                <ul class="text-red-700 text-sm list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h2 class="font-semibold text-blue-900 mb-2">Pay via GCash</h2>
                <p class="text-blue-800 text-sm">Please send the payment to the GCash account below and paste the reference number.</p>
                <div class="mt-3 bg-white rounded p-3 border border-blue-100">
                    <p class="text-sm"><span class="font-semibold">Account Name:</span> FoundU Subscriptions</p>
                    <p class="text-sm"><span class="font-semibold">GCash Number:</span> 09XX-XXX-XXXX</p>
                    <p class="text-sm"><span class="font-semibold">Amount:</span> {{ $organization->subscription_type === 'yearly' ? '₱9,999 (Yearly)' : '₱999 (Monthly)' }}</p>
                </div>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <h2 class="font-semibold text-gray-900 mb-2">Current Plan</h2>
                <ul class="text-sm text-gray-700 space-y-1">
                    <li>Plan: <span class="font-semibold capitalize">{{ $organization->subscription_type ?? 'monthly' }}</span></li>
                    <li>Status: <span class="font-semibold capitalize">{{ $organization->subscription_status }}</span></li>
                    @if($organization->trial_ends_at)
                    <li>Trial ends: <span class="font-semibold">{{ $organization->trial_ends_at->format('M d, Y') }}</span></li>
                    @endif
                </ul>
            </div>
        </div>

        <form action="{{ route('subscription.payment.submit', $organization->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="gcash_reference" class="block text-sm font-medium text-gray-700 mb-1">GCash Reference Number</label>
                <input type="text" id="gcash_reference" name="gcash_reference" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                       placeholder="e.g., XXXXXXXXXXXX">
            </div>
            <div class="mb-6">
                <label for="receipt" class="block text-sm font-medium text-gray-700 mb-1">Upload Receipt (optional)</label>
                <input type="file" id="receipt" name="receipt" accept="image/*"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                <p class="text-xs text-gray-500 mt-1">Accepted: JPG/PNG up to 4 MB.</p>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('landing') }}" class="text-gray-600 hover:text-gray-900">Back to site</a>
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-purple-700 transition">
                    Confirm Payment
                </button>
            </div>
        </form>
    </div>

    <div class="container" style="max-width:700px;margin:2rem auto">
        <div class="card p-4">
            <h3>Complete Payment</h3>
            <p><strong>Instructions:</strong> Scan the QR code below to complete your payment using GCash. Then enter the amount you paid and upload a screenshot as proof. Admin will verify your payment before activation.</p>

            <div style="text-align:center;margin:1rem 0">
                <img src="{{ $qrPath }}" alt="GCash QR" style="max-width:260px;border:1px solid #eee;padding:10px;background:#fff"/>
                <p class="text-muted">Scan the QR code with GCash → Send payment to the organization's account.</p>
            </div>

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($org->subscription_status === 'trial' && $org->trial_ends_at)
                <div class="alert alert-info">
                    Free trial active. Trial ends: <span id="trial-ends" data-ends="{{ $org->trial_ends_at }}">{{ $org->trial_ends_at }}</span>
                    <div id="countdown"></div>
                </div>
            @endif

            <form action="{{ route('org.payment.submit', $org) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Choose Plan</label>
                    <div>
                        <label><input type="radio" name="plan" value="monthly" checked> Monthly — ₱{{ number_format($prices['monthly'],2) }}</label>
                        &nbsp;&nbsp;
                        <label><input type="radio" name="plan" value="yearly"> Yearly — ₱{{ number_format($prices['yearly'],2) }}</label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Amount Paid (PHP)</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required value="{{ old('amount') }}">
                    @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Upload payment screenshot (jpg, png, pdf)</label>
                    <input type="file" name="screenshot" accept=".jpg,.jpeg,.png,.pdf" class="form-control" required>
                    @error('screenshot') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Submit Proof for Verification</button>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('start-trial-form').submit();" class="btn btn-outline-secondary">Start Free Trial</a>
                </div>
            </form>

            <form id="start-trial-form" action="{{ route('org.trial.start', $org) }}" method="POST" style="display:none;">
                @csrf
            </form>

            <p class="text-muted small mt-3">Note: We do not store your GCash credentials. You must scan our organisation QR using your GCash app and upload proof here. Accounts are activated only after admin verification.</p>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function(){
        const el = document.getElementById('trial-ends');
        if(!el) return;
        const ends = new Date(el.dataset.ends);
        const countdown = document.getElementById('countdown');

        function update() {
            const now = new Date();
            let diff = ends - now;
            if (diff <= 0) {
                countdown.textContent = 'Trial ended. Please submit payment to continue.';
                return;
            }
            const days = Math.floor(diff / (1000*60*60*24));
            const hours = Math.floor(diff / (1000*60*60)) % 24;
            const minutes = Math.floor(diff / (1000*60)) % 60;
            countdown.textContent = `Trial ends in ${days}d ${hours}h ${minutes}m.`;
        }
        update();
        setInterval(update, 60*1000);
    });
    </script>
</body>
</html>


