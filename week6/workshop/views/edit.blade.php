
@extends('layout')

@section('title', 'Edit Learning Resource')

@section('content')

<div class="main-content">
    <section>

        <h2>Update Resource Details</h2>

        @if ($errors)
            <ul class="errors">
                @foreach ($errors as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="post" enctype="multipart/form-data">

            <label for="title">Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ $title }}"
                required
            >

            <label for="description">Description</label>
            <textarea id="description" name="description">{{ $description }}</textarea>

            <label for="file">Change Resource Image</label>
            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <p>Current image: {{ $imagePath }}</p>

            <label for="altText">Alt Text</label>
            <input
                type="text"
                id="altText"
                name="altText"
                value="{{ $altText }}"
            >

            <label for="resourceURL">Resource URL</label>
            <input
                type="url"
                id="resourceURL"
                name="resourceURL"
                value="{{ $resourceURL }}"
            >

            <label for="courseID">Course</label>
            <select id="courseID" name="courseID" required>

                <option value="">Select a course</option>

                @foreach ($courses as $course)
                    <option
                        value="{{ $course['CourseID'] }}"
                        {{ (string) $courseID === (string) $course['CourseID'] ? 'selected' : '' }}
                    >
                        {{ $course['CourseName'] }}
                    </option>
                @endforeach

            </select>

            <button type="submit">Update Resource</button>

        </form>

        <p><a href="index.php">Back to Resources</a></p>

    </section>
</div>

@endsection
