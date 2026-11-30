@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1>Create Course</h1>
    @include('partials.errors')

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>
        <br>
        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>
        <br>
        <div>
            <label for="duration">Duration (weeks)</label>
            <input type="number" id="duration" name="duration" value="{{ old('duration') }}">
        </div>
        <br>
        <div>
            <label for="fee">Fee</label>
            <input type="number" step="0.01" id="fee" name="fee" value="{{ old('fee') }}">
        </div>
        <br>
        <div>
            <label for="difficulty">Difficulty</label>
            <select id="difficulty" name="difficulty">
                <option value="">-- Select Difficulty --</option>
                <option value="Easy" @selected(old('difficulty') == 'Easy')>Easy</option>
                <option value="Medium" @selected(old('difficulty') == 'Medium')>Medium</option>
                <option value="Hard" @selected(old('difficulty') == 'Hard')>Hard</option>
            </select>
        </div>
        <br>
        <div>
            <label>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active'))>
                Active
            </label>
        </div>
        <br>
        <button type="submit">Create Course</button>
    </form>
    <br>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
@endsection