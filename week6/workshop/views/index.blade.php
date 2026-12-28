@extends('layout')

@section('title', 'Student Learning Resources')

@section('content')

<div class="main-content">

    <section id="home">
        <h2>Welcome to Student Learning Resources</h2>
        <p>Find useful learning materials to support your studies.</p>
    </section>

    <section id="resources">
        <h2>Learning Resources</h2>

        <form method="GET" action="index.php">
            <input
                type="text"
                name="q"
                placeholder="Search resources..."
                value="{{ $search }}"
            >

            <select name="filter">
                <option value="">All Courses</option>

                @foreach ($courses as $course)
                    <option
                        value="{{ $course['CourseID'] }}"
                        {{ (string) $courseFilter === (string) $course['CourseID'] ? 'selected' : '' }}
                    >
                        {{ $course['CourseName'] }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Clear Filters</a>
        </form>

        <p>Found {{ $totalResources }} resource(s).</p>

        <div class="resource-grid">

            @forelse ($resources as $resource)

                @include('partials.resource-card', ['resource' => $resource])

            @empty

                <p>No resources found.</p>

            @endforelse

        </div>

        @if ($totalPages > 1)

            <div class="pagination">

                @if ($page > 1)
                    <a href="?q={{ urlencode($search) }}&filter={{ urlencode($courseFilter) }}&page={{ $page - 1 }}">
                        Previous
                    </a>
                @endif

                <span>Page {{ $page }} of {{ $totalPages }}</span>

                @if ($page < $totalPages)
                    <a href="?q={{ urlencode($search) }}&filter={{ urlencode($courseFilter) }}&page={{ $page + 1 }}">
                        Next
                    </a>
                @endif

            </div>

        @endif

    </section>

    <section id="subjects">
        <h2>Subjects</h2>

        <div>
            <h3>Programming</h3>
            <p>Learn programming concepts and languages.</p>
        </div>

        <div>
            <h3>Cybersecurity</h3>
            <p>Explore security and online protection.</p>
        </div>

        <div>
            <h3>Web Development</h3>
            <p>Learn how to build websites.</p>
        </div>
    </section>

    <section id="media">
        <h2>Learning Media</h2>

        <h3>HTML Tutorial Video</h3>
        <video controls width="400">
            <source src="HTML_tutorial.mp4" type="video/mp4">
        </video>

        <h3>HTML Voiceover</h3>
        <audio controls>
            <source src="HTML_Voiceover.wav" type="audio/wav">
        </audio>
    </section>

    <section id="about">
        <h2>About Us</h2>
        <p>This platform provides useful learning resources to students.</p>
    </section>

    <aside>
        <h2>Study Tips</h2>
        <ul>
            <li>Plan your study time.</li>
            <li>Practise regularly.</li>
            <li>Take short breaks.</li>
        </ul>
    </aside>

</div>

@endsection