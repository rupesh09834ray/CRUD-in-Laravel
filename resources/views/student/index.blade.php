<html>

<head>
    <meta charset="UTF-8">
    <title>Student Application</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* custom styles */
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }

        .card-header h2 {
            margin: 0;
            color: #343a40;
        }

        .btn-add {
            margin-bottom: 15px;
        }

        .table-container {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .table thead {
            background-color: #343a40;
            color: #fff;
        }

        .table tbody tr:hover {
            background-color: rgba(52, 58, 64, 0.1);
        }

        .action-buttons .btn {
            margin-right: 5px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <h2>Student Application</h2>
                    </div>
                    <div class="card-body">


                        <a href="{{ Route('student.create') }}" class="btn btn-success btn-sm btn-add"
                            title="Add new Student">
                            <i class="fa fa-plus" aria-hidden="true"></i> Add New Student
                        </a>


                        <form action="{{ route('student.index') }}" method="GET">
                            <input type="text" name="search" placeholder="Enter search term"
                                value="{{ $search ?? '' }}">
                            <button type="submit">Search</button>
                        </form>

                        <div class="table-responsive table-container">
                            <table class="table table-striped table-hover table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Class</th>
                                        <th scope="col">Contact </th>
                                        <th scope="col">Course</th>
                                        <th scope="col">Country</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>

                                @foreach ($datas as $data)
                                    <tbody>
                                        <!-- Example rows -->
                                        <tr>
                                            <th scope="row">{{ $data->id }}</th>
                                            <td>{{ $data->name }}</td>
                                            <td>{{ $data->class }}</td>
                                            <td>{{ $data->contact }}</td>
                                            <td>{{ $data->courses }}</td>
                                            <td>{{ $data->country }}</td>

                                            <td class="action-buttons">
                                                <a href="#" class="btn btn-primary btn-sm" title="View">View</a>


                                                <a href="{{ Route('student.edit', $data->id) }}"
                                                    class="btn btn-warning btn-sm" title="Edit">Edit</a>



                                                <form action="{{ route('student.destroy', $data->id) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Are you sure you want to delete this student?');">
                                                        Delete
                                                    </button>
                                                </form>


                                            </td>
                                        </tr>

                                        <!-- More rows as needed -->
                                    </tbody>
                                @endforeach
                            </table>
                        </div> <!-- /.table-responsive -->
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div> <!-- /.col -->
        </div> <!-- /.row -->
    </div> <!-- /.container -->

    <!-- Bootstrap JS (optional for some interactive components) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome for icons (if needed) -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

</html>
