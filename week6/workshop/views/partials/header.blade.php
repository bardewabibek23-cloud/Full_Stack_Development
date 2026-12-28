<header>
    <h1>Student Learning Resources</h1>
    <p>Resources for students</p>

    <nav>
        <a href="index.php#home">Home</a>
        <a href="index.php#resources">Resources</a>
        <a href="index.php#subjects">Subjects</a>
        <a href="index.php#media">Media</a>
        <a href="index.php#about">About</a>

        @if ($username)
            <span>Welcome, {{ $username }}</span>
            <a href="logout.php">Logout</a>
        @else
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        @endif
    </nav>
</header>