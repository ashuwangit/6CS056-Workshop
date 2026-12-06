<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
</head>
<body>
    @include('partials.navbar')

    <h1>Create Course</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        <div>
            <label for="name">Course Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="duration">Duration</label>
            <input id="duration" type="text" name="duration" value="{{ old('duration') }}" required>
        </div>

        <div>
            <label for="fee">Fee</label>
            <input id="fee" type="number" step="0.01" name="fee" value="{{ old('fee') }}" required>
        </div>

        <button type="submit">Save Course</button>
    </form>

    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</body>
</html>