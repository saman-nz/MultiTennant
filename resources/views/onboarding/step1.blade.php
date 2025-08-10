<!DOCTYPE html>
<html>
<head>
    <title>Step 1 - Account Info</title>
</head>
<body>
    <h1>Step 1: Account Information</h1>
    <form method="POST" action="{{ route('onboarding.step1') }}">
        @csrf
        <label>Full Name:</label>
        <input type="text" name="full_name" value="{{ old('full_name') }}" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>

        <button type="submit">Next</button>
    </form>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>
