<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h3>Student Details</h3>
        </div>

        <div class="card-body">

            <p>
                <span class="label">ID:</span>
                {{ $student->id }}
            </p>

            <p>
                <span class="label">Name:</span>
                {{ $student->name }}
            </p>

            <p>
                <span class="label">Email:</span>
                {{ $student->email }}
            </p>

            <p>
                <span class="label">Age:</span>
                {{ $student->age }}
            </p>

            <p>
                <span class="label">Created At:</span>
                    {{ $student->created_at->format('F d, Y h:i A') }}           
            </p>

            <a href="{{ route('students.index') }}"
            class="btn btn-secondary mt-2">
                Back
            </a>

        </div>

    </div>

</div>

</body>
</html>