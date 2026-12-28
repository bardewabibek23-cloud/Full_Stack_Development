
@extends('layout')

@section('title', 'Register')

@section('content')

<div class="main-content">
    <section>

        <h2>Create an Account</h2>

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

            <button type="submit">Register</button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </section>
</div>

@endsection
