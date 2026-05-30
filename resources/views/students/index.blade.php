<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="page-title mb-1">
                Student Management System
            </h1>
        </div>

        <a href="{{ route('students.create') }}"
        class="btn btn-primary px-4">
            + Add Student
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <div class="mb-3">

        <span class="badge bg-primary badge-total">
            Total Students: {{ $students->count() }}
        </span>

    </div>

    <div class="card">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th width="80">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th width="100">Age</th>
                            <th width="260">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($students as $student)

                            <tr>

                                <td>
                                    <strong>{{ $student->id }}</strong>
                                </td>

                                <td>{{ $student->name }}</td>

                                <td>{{ $student->email }}</td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $student->age }}
                                    </span>
                                </td>

                                <td>

                                    <div class="actions-wrapper">

                                        <a href="{{ route('students.show', $student->id) }}"
                                           class="action-btn btn-view text-decoration-none">

                                            <i class="bi bi-eye"></i>
                                            View
                                        </a>

                                        <a href="{{ route('students.edit', $student->id) }}"
                                           class="action-btn btn-edit text-decoration-none">

                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route('students.destroy', $student->id) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm action-btn btn-delete"
                                                    onclick="return confirm('Are you sure you want to delete this student?')">

                                                <i class="bi bi-trash"></i>
                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center text-muted">
                                    No students found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>