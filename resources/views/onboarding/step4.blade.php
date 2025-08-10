<!DOCTYPE html>
<html>
<head>
    <title>Step 4 - Billing Information</title>
</head>
<body>
    <h1>Step 4: Billing Information</h1>

    <form method="POST" action="{{ route('onboarding.step4') }}">
        @csrf
        <label>Billing Name:</label>
        <input type="text" name="billing_name" value="{{ old('billing_name') }}" required><br><br>

        <label>Billing Address:</label>
        <input type="text" name="billing_address" value="{{ old('billing_address') }}" required><br><br>

        <label>Country:</label>
        <input type="text" name="country" value="{{ old('country') }}" required><br><br>

        <label>Phone Number:</label>
        <input type="text" name="phone_number" value="{{ old('phone_number') }}" required placeholder="+923001234567"><br><br>

        <button type="submit">Next</button>
    </form>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>
