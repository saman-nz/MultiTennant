<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OnboardingSession;

class OnboardingController extends Controller
{
    public function step1()
    {
        return view('onboarding.step1');
    }

    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:onboarding_sessions,email',
        ]);

        OnboardingSession::create($validated);

        return redirect()->route('onboarding.step2');
    }
    public function step2()
{
    return view('onboarding.step2');
}

public function storeStep2(Request $request)
{
    $validated = $request->validate([
        'password' => [
            'required',
            'confirmed', // checks against password_confirmation field
            'min:8',
            'regex:/[a-z]/',      // at least one lowercase letter
            'regex:/[A-Z]/',      // at least one uppercase letter
            'regex:/[0-9]/',      // at least one number
            'regex:/[@$!%*?&]/',  // at least one special character
        ],
    ]);

    // For now, we'll just grab the latest onboarding session
    // (In production, you’d use session or token to find correct record)
    $onboardingSession = \App\Models\OnboardingSession::latest()->first();

    if ($onboardingSession) {
        $onboardingSession->update([
            'hashed_password' => bcrypt($validated['password']),
        ]);
    }

    return redirect()->route('onboarding.step3');
}
public function step3()
{
    return view('onboarding.step3');
}

public function storeStep3(Request $request)
{
    $validated = $request->validate([
        'company_name' => 'required|string|max:255',
        'subdomain'    => [
            'required',
            'regex:/^[a-z0-9-]+$/', // only lowercase letters, numbers, dashes
            'unique:onboarding_sessions,subdomain',
            'not_in:admin,www,landlord', // reserved words
        ],
        'industry'     => 'nullable|string|max:255',
        'company_size' => 'nullable|string|max:255',
    ]);

    // Find latest onboarding session (in real app, you'd use session token)
    $onboardingSession = \App\Models\OnboardingSession::latest()->first();

    if ($onboardingSession) {
        $onboardingSession->update($validated);
    }

    return redirect()->route('onboarding.step4');
}
public function step4()
{
    return view('onboarding.step4');
}

public function storeStep4(Request $request)
{
    $validated = $request->validate([
        'billing_name'    => 'required|string|max:255',
        'billing_address' => 'required|string|max:255',
        'country'         => 'required|string|max:100',
        'phone_number'    => [
            'required',
            'regex:/^\+?[0-9]{7,15}$/', // E.164 format (e.g., +923001234567)
        ],
    ]);

    // Get latest onboarding session
    $onboardingSession = \App\Models\OnboardingSession::latest()->first();

    if ($onboardingSession) {
        $onboardingSession->update($validated);
    }

    return redirect()->route('onboarding.step5');
}
public function step5()
{
    // Get latest onboarding session (in real app, use session ID/token)
    $onboardingSession = \App\Models\OnboardingSession::latest()->first();

    return view('onboarding.step5', compact('onboardingSession'));
}

public function storeStep5()
{
    $onboardingSession = \App\Models\OnboardingSession::latest()->first();

    if (!$onboardingSession) {
        return redirect()->route('onboarding.step1')->withErrors('No onboarding session found.');
    }

    // Final validation: Ensure all required fields are filled
    if (!$onboardingSession->full_name || !$onboardingSession->email ||
        !$onboardingSession->hashed_password || !$onboardingSession->company_name ||
        !$onboardingSession->subdomain || !$onboardingSession->billing_name ||
        !$onboardingSession->billing_address || !$onboardingSession->country ||
        !$onboardingSession->phone_number) {

        return redirect()->route('onboarding.step1')->withErrors('Incomplete onboarding data.');
    }

    // Mark onboarding as completed
    $onboardingSession->update(['status' => 'completed']);

    // Dispatch provisioning job
    \App\Jobs\ProvisionTenant::dispatch($onboardingSession);

    return redirect()->away("http://{$onboardingSession->subdomain}.myapp.test");
}

}
