<article class="resource-card">

    @if (!empty($resource['ImagePath']))
        <img
            src="{{ $resource['ImagePath'] }}"
            alt="{{ $resource['AltText'] }}"
        >
    @endif

    <h3>{{ $resource['Title'] }}</h3>

    <p>{{ $resource['Description'] }}</p>

    <p>Course: {{ $resource['CourseName'] }}</p>

    <a href="{{ $resource['ResourceURL'] }}">Visit Resource</a>

    <a href="edit.php?id={{ $resource['ResourceID'] }}">Edit</a>

    <a href="delete.php?id={{ $resource['ResourceID'] }}">Delete</a>

</article>