
@extends('layout')

@section('title', 'Delete Learning Resource')

@section('content')

<div class="main-content">
    <section>

        <h2>Confirm Deletion</h2>

        <p>Are you sure you want to delete this resource?</p>

        <h3>{{ $resource['Title'] }}</h3>

        <form method="post">
            <button type="submit">Yes, Delete Resource</button>
        </form>

        <p>
            <a href="index.php">Cancel and Go Back</a>
        </p>

    </section>
</div>

@endsection
