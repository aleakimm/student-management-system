<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
            overflow:hidden;
        }

        /* HEADER COLOR MATCHING INDEX TABLE */
        .card-header{
            background:#1f4e79;
            color:white;
            padding:18px 20px;
            border-bottom:none;
        }

        .card-header h3{
            margin:0;
            font-weight:600;
            font-size:20px;
        }

        .card-body p{
            margin-bottom:12px;
            font-size:15px;
        }

        .btn{
            border-radius:8px;
        }

        .label{
            color:#1f4e79;
            font-weight:600;
        }

    </style>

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
                {{ $student->created_at }}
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