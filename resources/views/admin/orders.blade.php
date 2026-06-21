<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders</title>

    @include('admin.css')

</head>

<body>


    <div class="container-scroller">


        @include('admin.sidebar')


        <div class="main-panel">

            <div class="content-wrapper">


                <div class="card">


                    {{-- Success Message --}}
                    @if (session()->has('message'))
                        <div class="alert alert-success" id="success-alert">
                            {{ session()->get('message') }}
                        </div>


                        <script>
                            setTimeout(function() {

                                let alert = document.getElementById('success-alert');

                                if (alert) {
                                    alert.style.display = 'none';
                                }

                            }, 5000);
                        </script>
                    @endif



                    <div class="card-body">


                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h3>
                                Orders
                            </h3>


                            <form action="{{ url('orders') }}" method="GET">

                                <div class="input-group">

                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search Order" color:white;>

                                    <button class="btn btn-primary">
                                        Search
                                    </button>

                                </div>

                            </form>

                        </div>


                        <div class="table-responsive">


                            <table class="table table-bordered">


                                <tr>

                                    <th>User</th>

                                    <th>Email</th>

                                    <th>Food</th>

                                    <th>Quantity</th>

                                    <th>Price</th>

                                    <th>Status</th>

                                    <th>Action</th>

                                </tr>



                                @foreach ($orders as $order)
                                    <tr>


                                        <td>
                                            {{ $order->user->name ?? 'Guest' }}
                                        </td>



                                        <td>
                                            {{ $order->user->email ?? '-' }}
                                        </td>



                                        <td>
                                            {{ $order->food_name }}
                                        </td>



                                        <td>
                                            {{ $order->quantity }}
                                        </td>



                                        <td>
                                            ₹ {{ $order->price }}
                                        </td>




                                        <td>


                                            @if ($order->status == 'Approved')
                                                <span class="badge badge-success">
                                                    Approved
                                                </span>
                                            @elseif($order->status == 'Rejected')
                                                <span class="badge badge-danger">
                                                    Rejected
                                                </span>
                                            @else
                                                <span class="badge badge-warning">
                                                    Pending
                                                </span>
                                            @endif


                                        </td>





                                        <td>


                                            @if ($order->status == 'Pending')
                                                <a href="{{ url('order-approve/' . $order->id) }}"
                                                    class="btn btn-success btn-sm">

                                                    Approve

                                                </a>




                                                <a href="{{ url('order-reject/' . $order->id) }}"
                                                    class="btn btn-danger btn-sm">

                                                    Reject

                                                </a>
                                            @else
                                                <span class="text-muted">
                                                    Completed
                                                </span>

                                                <a href="{{ url('order-delete/' . $order->id) }}"
                                                    class="btn btn-warning btn-sm my-4">

                                                    Delete

                                                </a>
                                            @endif



                                        </td>



                                    </tr>
                                @endforeach



                            </table>


                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>



    @include('admin.script')


</body>

</html>
