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
                    Update Chefs
                </h3>
                <form action="{{ url('edit_chef/' . $chef->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="text" name="name" value="{{ $chef->name }}" class="form-control">

                    <br>

                    <input type="text" name="speciality" value="{{ $chef->speciality }}" class="form-control">

                    <br>

                    <img src="{{ asset('chef_images/' . $chef->image) }}"
                        style="width:150px; height:150px; object-fit:cover;">
                    <br><br>

                    <input type="file" name="image" class="form-control">

                    <br>

                    <button type="submit" class="btn btn-primary me-2">
                        Update Chef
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
