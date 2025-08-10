<!DOCTYPE html>
<html>
<head>
    <title>Step 2 - Password Setup</title>
</head>
<body>
    <h1>Step 2: Set Your Password</h1>

    <form method="POST" action="{{ route('onboarding.step2') }}">
        @csrf
        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <label>Confirm Password:</label>
        <input type="password" name="password_confirmation" required><br><br>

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
