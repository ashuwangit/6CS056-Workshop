<!DOCTYPE html>
<html>
<head><title>Student Details</title></head>
<body>
    <h1>{{ $student->name }}</h1>
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address ?? '—' }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth ?? '—' }}</p>
    <a href="{{ route('students.edit', $student) }}">Edit</a> | <a href="{{ route('students.index') }}">Back to Students</a>
</body>
</html>