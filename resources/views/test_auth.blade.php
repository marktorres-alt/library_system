<!DOCTYPE html>
<html>
<head>
    <title>Auth Test</title>
</head>
<body>
    <h1>Authentication Test</h1>
    
    @guest
        <p>User is not authenticated</p>
        <a href="{{ route('login') }}">Login</a> |
        <a href="{{ route('register') }}">Register</a>
    @else
        <p>User is authenticated: {{ Auth::user()->email }}</p>
        <p>Role: {{ Auth::user()->role }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endguest
    
    <h2>Route Test Results:</h2>
    <ul>
        <li>Login route exists: @if(Route::has('login')) ✅ @else ❌ @endif</li>
        <li>Register route exists: @if(Route::has('register')) ✅ @else ❌ @endif</li>
        <li>Auth middleware working: @if(auth()->check()) ✅ @else ❌ @endif</li>
    </ul>
</body>
</html>
