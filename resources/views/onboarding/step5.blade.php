<!DOCTYPE html>
<html>
<head>
    <title>Step 5 - Confirmation</title>
</head>
<body>
    <h1>Step 5: Confirm Your Details</h1>

    <h3>Account Info</h3>
    <p>{{ $onboardingSession->full_name }} - {{ $onboardingSession->email }}</p>

    <h3>Company Info</h3>
    <p>{{ $onboardingSession->company_name }} ({{ $onboardingSession->subdomain }}.myapp.test)</p>

    <h3>Billing Info</h3>
    <p>{{ $onboardingSession->billing_name }}, {{ $onboardingSession->billing_address }}, {{ $onboardingSession->country }} - {{ $onboardingSession->phone_number }}</p>

    <form method="POST" action="{{ route('onboarding.step5') }}">
        @csrf
        <button type="submit">Finish & Create Account</button>
    </form>
</body>
</html>
