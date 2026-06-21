<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    @include('admin.css')
</head>

<body>

    <div class="container-scroller">


        @include('admin.sidebar')

        <div class="main-panel">
            <div class="content-wrapper">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ url('/food') }}" class="btn btn-success">
                        + Add Food
                    </a>
                </div>

                @include('admin.header')
                @if (session()->has('message'))
                    <div id="success-alert" class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>

                    <script>
                        setTimeout(function() {
                            document.getElementById('success-alert').style.display = 'none';
                        }, 10000);
                    </script>
                @endif

                <table class="table table-bordered">

                    <tr>
                        <th>Food Name</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>


                    @foreach ($data as $food)
                        <tr>

                            <td>{{ $food->title }}</td>

                            <td>{{ $food->price }}</td>

                            <td>{{ $food->description }}</td>

                            <td>
                                <img src="/foodimage/{{ $food->image }}" class="img-fluid rounded"
                                    style="width:150px;height:100px;object-fit:cover;">
                            </td>
                            <td>
                                <a href="{{ url('/update_food/' . $food->id) }}" class="btn btn-primary">
                                    Update
                                </a>

                                <a href="{{ url('/delete_food/' . $food->id) }}"
                                    onclick="return confirm('Are you sure delete this food?')" class="btn btn-danger">
                                    Delete
                                </a>
                            </td>

                        </tr>
                    @endforeach

                </table>

            </div>
        </div>

    </div>

    @include('admin.script')

</body>

</html>
