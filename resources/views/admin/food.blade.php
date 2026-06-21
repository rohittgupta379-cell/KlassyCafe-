<!DOCTYPE html>
<html lang="en">

<head>
    <title>Add Food</title>
    @include('admin.css')

    <style>
        .form-control {
            background-color: white !important;
            color: black !important;
            border: 1px solid #ced4da !important;
        }

        .form-control:focus {
            background-color: white !important;
            color: black !important;
        }

        label {
            color: white;
            font-weight: bold;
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
                        <h4>Add Food</h4>
                    </div>
                    @if (session()->has('message'))
                        <div class="alert alert-success" id="success-alert">
                            {{ session()->get('message') }}
                        </div>

                        <script>
                            setTimeout(function() {
                                document.getElementById('success-alert').style.display = 'none';
                            }, 10000); // 10 seconds
                        </script>
                    @endif

                    <div class="card-body">

                        <form action="{{ url('upload_food') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label>Food Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Price</label>
                                <input type="text" name="price" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="4" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Food Image</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Add Food
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

    @include('admin.script')

</body>

</html>
