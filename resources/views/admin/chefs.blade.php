<!DOCTYPE html>
<html>

<head>

    @include('admin.css')

</head>

<body>

    <div class="container-scroller">

        @include('admin.sidebar')


        <div class="main-panel">

            <div class="content-wrapper">


                @if (session()->has('message'))
                    <div class="alert alert-success" id="success-alert">
                        {{ session()->get('message') }}
                    </div>
                @endif

                <script>
                    setTimeout(function() {
                        let alert = document.getElementById('success-alert');
                        if (alert) {
                            alert.style.display = 'none';
                        }
                    }, 10000); // 10000 ms = 10 seconds
                </script>



                <div class="d-flex justify-content-between mb-3">

                    <h3>
                        Chef List
                    </h3>


                    <a href="{{ url('add_chef') }}" class="btn btn-primary">

                        + Add Chef

                    </a>


                </div>



                <table class="table table-bordered bg-white">


                    <tr>

                        <th>
                            Name
                        </th>

                        <th>
                            Speciality
                        </th>

                        <th>
                            Image
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>



                    @foreach ($chefs as $chef)
                        <tr>


                            <td>
                                {{ $chef->name }}
                            </td>


                            <td>
                                {{ $chef->speciality }}
                            </td>

                            <td>
                                <img src="{{ asset('chef_images/' . $chef->image) }}" class="img-fluid"
                                    style="width:100px; height:80px; object-fit:cover;">
                            </td>




                            <td>

                                <a href="{{ url('update_chef/' . $chef->id) }}" class="btn btn-success">

                                    Update

                                </a>

                                <a href="{{ url('delete_chef/' . $chef->id) }}" class="btn btn-danger"
                                    onclick="return confirm('Are you sure to delete this chef?')">

                                    Delete

                                </a>

                            </td>


                        </tr>
                    @endforeach



                </table>


            </div>

        </div>


    </div>


</body>

</html>
