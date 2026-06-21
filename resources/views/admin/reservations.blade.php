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


            <div class="card">

                <div class="container">


                    {{-- Success Message --}}

                    @if (session()->has('message'))

                        <div class="alert alert-success" id="success-alert">
                            {{ session()->get('message') }}
                        </div>


                        <script>

                            setTimeout(function(){

                                let alert = document.getElementById('success-alert');

                                if(alert){
                                    alert.style.display = 'none';
                                }

                            },10000);

                        </script>

                    @endif



                    <h3 class="mb-4">
                        Reservations
                    </h3>



                    <table class="table table-bordered">


                        <thead>

                            <tr>

                                <th>Name</th>

                                <th>Email</th>

                                <th>Phone</th>

                                <th>Guests</th>

                                <th>Date</th>

                                <th>Time</th>

                                <th>Message</th>

                                <th>Status</th>

                                <th>Action</th>

                            </tr>


                        </thead>



                        <tbody>


                        @foreach($data as $reservation)


                            <tr>


                                <td>
                                    {{ $reservation->name }}
                                </td>


                                <td>
                                    {{ $reservation->email }}
                                </td>


                                <td>
                                    {{ $reservation->phone }}
                                </td>


                                <td>
                                    {{ $reservation->guests }}
                                </td>


                                <td>
                                    {{ $reservation->date }}
                                </td>


                                <td>
                                    {{ $reservation->time }}
                                </td>


                                <td>
                                    {{ $reservation->message }}
                                </td>



                                {{-- Status --}}

                                <td>


                                    @if($reservation->status == 'Accepted')


                                        <span class="badge bg-success">
                                            Accepted
                                        </span>


                                    @elseif($reservation->status == 'Rejected')


                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>


                                    @else


                                        <span class="badge bg-warning">
                                            Pending
                                        </span>


                                    @endif


                                </td>




                                {{-- Action Buttons --}}

                                <td>


                                    <a href="{{ url('reservation-accept/'.$reservation->id) }}"
                                       class="btn btn-success btn-sm">

                                        Accept

                                    </a>



                                    <a href="{{ url('reservation-reject/'.$reservation->id) }}"
                                       class="btn btn-warning btn-sm">

                                        Reject

                                    </a>



                                    <a href="{{ url('reservation-delete/'.$reservation->id) }}"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete?')">

                                        Delete

                                    </a>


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


</body>

</html>