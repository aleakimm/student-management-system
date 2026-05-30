<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        .card-header{
            background:#1f4e79;
            color:white;
            border:none;
            border-radius:12px 12px 0 0 !important;
        }

        .form-label{
            font-weight:600;
        }

        .form-control{
            border-radius:8px;
        }

        .btn{
            border-radius:8px;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">

            <h3 class="mb-0">
                Add Student
            </h3>

        </div>

        <div class="card-body">

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('students.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Name
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Enter student name">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Enter email address">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Age
                    </label>

                    <input type="number"
                           name="age"
                           class="form-control"
                           value="{{ old('age') }}"
                           placeholder="Enter age">

                </div>

                <button type="submit"
                        class="btn btn-primary">

                    Save Student

                </button>

                <a href="{{ route('students.index') }}"
                   class="btn btn-outline-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>