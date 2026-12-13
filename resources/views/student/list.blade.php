@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>
    <a href="{{ route('students.create') }}">Create Student</a>

    <div class="form-group" style="margin-top: 12px; margin-bottom: 12px;">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name or email..."
        >
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-results">
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <a href="{{ route('students.show', $student) }}">View</a>
                        <a href="{{ route('students.edit', $student) }}">Edit</a>
                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display: inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div id="student-pagination" style="margin-top: 12px;">
        <button type="button" id="prev-page" disabled>Previous</button>
        <span id="page-info" style="margin: 0 10px;">Page 1 of 1</span>
        <button type="button" id="next-page" disabled>Next</button>
    </div>

    <script>
        const studentSearchInput = document.querySelector('#student-search');
        const studentResults = document.querySelector('#student-results');
        const prevPageBtn = document.querySelector('#prev-page');
        const nextPageBtn = document.querySelector('#next-page');
        const pageInfo = document.querySelector('#page-info');

        let studentAbortController = null;
        let studentSearchTimeout;
        let currentPage = 1;
        let lastPage = 1;

        async function loadStudents(page = 1, search = '') {
            if (studentAbortController) {
                studentAbortController.abort();
            }
            studentAbortController = new AbortController();

            const params = new URLSearchParams({
                page: page,
                per_page: 5,
                search: search
            });

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentAbortController.signal
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const payload = await response.json();
                const students = payload.data ?? [];

                currentPage = payload.current_page ?? 1;
                lastPage = Math.max(1, payload.last_page ?? 1);

                pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;
                prevPageBtn.disabled = currentPage <= 1;
                nextPageBtn.disabled = currentPage >= lastPage;

                if (students.length === 0) {
                    studentResults.innerHTML = `
                        <tr>
                            <td colspan="5">No students found.</td>
                        </tr>
                    `;
                    return;
                }

                studentResults.innerHTML = students.map(student => buildStudentRow(student)).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error('Failed to load students:', error);
                studentResults.innerHTML = `
                    <tr>
                        <td colspan="5">An error occurred while loading students. Please try again.</td>
                    </tr>
                `;
            }
        }

        studentSearchInput.addEventListener('input', function() {
            clearTimeout(studentSearchTimeout);
            const query = this.value;
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1, query);
            }, 300);
        });

        prevPageBtn.addEventListener('click', function() {
            if (currentPage > 1) {
                loadStudents(currentPage - 1, studentSearchInput.value);
            }
        });

        nextPageBtn.addEventListener('click', function() {
            if (currentPage < lastPage) {
                loadStudents(currentPage + 1, studentSearchInput.value);
            }
        });

        function buildStudentRow(student) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            return `
                <tr>
                    <td>${student.id}</td>
                    <td>${student.name}</td>
                    <td>${student.email}</td>
                    <td>${student.phone}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" style="display: inline">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1, '');
        });
    </script>
@endsection