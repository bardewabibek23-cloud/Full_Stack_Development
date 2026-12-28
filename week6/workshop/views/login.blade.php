
@extends('layout')

@section('title', 'Login')

@section('content')

<div class="main-content">
    <section>

        <h2>User Login</h2>

        @if ($error)
            <p class="errors">
                {{ $error }}
            </p>
        @endif

        <form method="post">

            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter your username"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </section>
</div>

@endsection
