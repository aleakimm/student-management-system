<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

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

        /* HEADER MATCHING YOUR BLUE THEME */
        .card-header{
            background:#1f4e79;
            color:white;
            padding:18px 20px;
            border-bottom:none;
        }

        .card-header h3{
            margin:0;
            font-size:20px;
            font-weight:600;
        }

        .form-label{
            font-weight:600;
            color:#1f4e79;
        }

        .form-control{
            border-radius:8px;
            padding:10px;
        }

        .btn{
            border-radius:8px;
            padding:8px 18px;
            font-weight:500;
        }

        .btn-primary{
            background:#1f4e79;
            border:none;
        }

        .btn-primary:hover{
            background:#163a5c;
        }

        .btn-secondary{
            background:#e2e6ea;
            color:#333;
            border:none;
        }

        .btn-secondary:hover{
            background:#cfd4da;
        }

        .error-box{
            border-radius:8px;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h3>Edit Student</h3>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger error-box">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('students.update', $student->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $student->name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $student->email) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number"
                           name="age"
                           class="form-control"
                           value="{{ old('age', $student->age) }}">
                </div>

                <div class="d-flex gap-2 mt-4">

                    <button type="submit" class="btn btn-primary">
                        Update Student
                    </button>

                    <a href="{{ route('students.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>