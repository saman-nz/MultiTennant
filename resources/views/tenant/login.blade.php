<!DOCTYPE html>
<html>
<head>
    <title>Tenant Login</title>
</head>
<body>
    <h1>Login</h1>
    <form method="POST" action="{{ route('tenant.login') }}">
        @csrf
        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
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
