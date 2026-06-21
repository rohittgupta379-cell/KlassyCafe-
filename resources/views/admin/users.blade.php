<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    @include('admin.css')

    <style>
        .content-wrapper {
            background: #f4f6f9 !important;
            min-height: 100vh;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: #6a769b;
            color: white;
            font-weight: bold;
        }

        .table {
            background: white;
        }

        .table thead {
            background: #cdd7f4;
            color: black;
        }

        .table tbody tr:hover {
            background: #f1f5ff;
        }

        .badge-success {
            background: #28a745;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .badge-info {
            background: #17a2b8;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .btn-danger {
            border-radius: 5px;
        }

        h4 {
            margin-bottom: 0;
        }
    </style>
</head>

<body>

    <div class="container-scroller">

        @include('admin.sidebar')

        <div class="main-panel">
            <div class="content-wrapper">

                <div class="card">

                    <div class="card-header">
                        <h4>Users Table</h4>
                    </div>

                    @if (session()->has('message'))
                        <div class="alert alert-success m-3" id="success-alert">
                            {{ session()->get('message') }}
                        </div>
                    @endif

                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>User Type</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>

                                        <td>{{ $user->name }}</td>

                                        <td>{{ $user->email }}</td>

                                        <td>
                                            @if ($user->usertype == 1)
                                                <span class="badge badge-success">Admin</span>
                                            @else
                                                <span class="badge badge-info">User</span>
                                            @endif
                                        </td>

                                        <td>{{ $user->created_at }}</td>

                                        <td>
                                            @if ($user->usertype == 1)
                                                <span class="badge badge-warning">Not Allowed</span>
                                            @else
                                                <a href="{{ url('delete_user', $user->id) }}"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                                    Delete
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        </div>

    </div>

    @include('admin.script')

    <script>
        setTimeout(function() {
            let alertBox = document.getElementById('success-alert');

            if (alertBox) {
                alertBox.style.display = 'none';
            }
        }, 10000); // 10 seconds
    </script>

</body>

</html>
