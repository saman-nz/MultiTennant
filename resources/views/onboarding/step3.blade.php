<!DOCTYPE html>
<html>
<head>
    <title>Step 3 - Company Details</title>
</head>
<body>
    <h1>Step 3: Company Details</h1>

    <form method="POST" action="{{ route('onboarding.step3') }}">
        @csrf
        <label>Company Name:</label>
        <input type="text" name="company_name" value="{{ old('company_name') }}" required><br><br>

        <label>Subdomain:</label>
        <input type="text" name="subdomain" value="{{ old('subdomain') }}" required>
        <small>Only lowercase letters, numbers, and dashes</small><br><br>

        <label>Industry (optional):</label>
        <input type="text" name="industry" value="{{ old('industry') }}"><br><br>

        <label>Company Size (optional):</label>
        <input type="text" name="company_size" value="{{ old('company_size') }}"><br><br>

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
