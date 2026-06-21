<!DOCTYPE html>
<html>

<head>
    <title>My Cart</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body>

    <div class="container mt-5">

        <h2 class="text-center mb-4">My Cart</h2>
        @if (session()->has('message'))
            <div class="alert alert-success" id="message">
                {{ session()->get('message') }}
            </div>

            <script>
                setTimeout(function() {
                    document.getElementById('message').style.display = 'none';
                }, 5000);
            </script>
        @endif

        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Food Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @php
                    $total = 0;
                @endphp

                @foreach ($cart as $item)
                    <tr>

                        <td>{{ $item->food->title }}</td>

                        <td>${{ $item->food->price }}</td>

                        <td>{{ $item->quantity }}</td>

                        <td>
                            <img src="/foodimage/{{ $item->food->image }}" width="100">
                        </td>

                        <td>
                            <a href="{{ url('remove_cart', $item->id) }}" class="btn btn-danger">
                                Remove
                            </a>

                            <a href="{{ url('/') }}" class="btn btn-warning">
                                Back
                            </a>

                        </td>

                    </tr>

                    @php
                        $total += $item->food->price * $item->quantity;

                    @endphp
                @endforeach


            </tbody>

        </table>

        <div class="text-end">

            <h3>
                Total Price : ${{ $total }}


            </h3>
            <a href="{{ url('/place-order') }}" class="btn btn-success">
                All Book Now
            </a>

        </div>


    </div>

</body>

</html>
