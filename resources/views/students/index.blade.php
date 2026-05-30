<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background-color:#f4f6f9;
        }

        .page-title{
            font-weight:700;
            color:#1f4e79;
        }

        .card{
            border:none;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        .table thead th{
            background:#1f4e79;
            color:white;
            border:none;
            padding:15px;
            font-weight:600;
        }

        .table tbody tr:hover{
            background:#f8f9fa;
        }

        .btn{
            border-radius:10px;
            font-weight:500;
        }

        .badge-total{
            font-size:14px;
            padding:10px 15px;
        }

        /* Action buttons styling */
        .action-btn{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:6px 12px;
            border-radius:50px;
            font-size:13px;
            transition:0.2s ease-in-out;
        }

        .action-btn i{
            font-size:14px;
        }

        .btn-view{
            background:#e0f2ff;
            color:#0d6efd;
            border:1px solid #b6e0ff;
        }

        .btn-view:hover{
            background:#0d6efd;
            color:white;
        }

        .btn-edit{
            background:#fff3cd;
            color:#b58900;
            border:1px solid #ffe69c;
        }

        .btn-edit:hover{
            background:#ffc107;
            color:#000;
        }

        .btn-delete{
            border-radius:50px;
        }

        .actions-wrapper{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="page-title mb-1">
                Student Management System
            </h1>

            <p class="text-muted">
                Manage student records efficiently.
            </p>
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
                                <span class="badge bg-info">
                                    {{ $student->age }}
                                </span>
                            </td>

                            <td>

                                <div class="actions-wrapper">

                                    <!-- VIEW BUTTON -->
                                    <a href="{{ route('students.show', $student->id) }}"
                                       class="action-btn btn-view text-decoration-none">

                                        <i class="bi bi-eye"></i>
                                        View
                                    </a>

                                    <!-- EDIT BUTTON -->
                                    <a href="{{ route('students.edit', $student->id) }}"
                                       class="action-btn btn-edit text-decoration-none">

                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <!-- DELETE BUTTON -->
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>