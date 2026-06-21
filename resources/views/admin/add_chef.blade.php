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


                <h3 class="mb-4">
                    Add Chef
                </h3>



                <form action="{{ url('add_chef') }}" method="POST" enctype="multipart/form-data">


                    @csrf


                    <div class="form-group">

                        <label>
                            Chef Name
                        </label>

                        <input type="text" name="name" class="form-control" placeholder="Enter Chef Name">

                    </div>



                    <div class="form-group">

                        <label>
                            Speciality
                        </label>

                        <input type="text" name="speciality" class="form-control" placeholder="Chef Speciality">

                    </div>




                    <div class="form-group">

                        <label>
                            Chef Image
                        </label>

                        <input type="file" name="image" class="form-control">

                    </div>




                    <button class="btn btn-success">

                        Add Chef

                    </button>



                    <a href="{{ url('chefs') }}" class="btn btn-secondary">

                        Back

                    </a>


                </form>



            </div>

        </div>


    </div>


</body>

</html>
