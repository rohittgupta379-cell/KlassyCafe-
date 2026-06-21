<!DOCTYPE html>
<html>

<head>

    <title>Update Food</title>

    @include('admin.css')

</head>

<body>


    <div class="container-scroller">

        @include('admin.sidebar')


        <div class="main-panel">

            <div class="content-wrapper">


                @include('admin.header')


                <h2>Update Food</h2>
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


                <form action="{{ url('/update_food/' . $food->id) }}" method="POST" enctype="multipart/form-data">

                    @csrf


                    <div class="form-group">

                        <label>Food Name</label>

                        <input type="text" name="title" value="{{ $food->title }}" class="form-control">

                    </div>



                    <div class="form-group">

                        <label>Price</label>

                        <input type="text" name="price" value="{{ $food->price }}" class="form-control">

                    </div>



                    <div class="form-group">

                        <label>Description</label>

                        <textarea name="description" class="form-control">

{{ $food->description }}

</textarea>

                    </div>



                    <div class="form-group">

                        <label>Current Image</label><br>

                        <img src="/foodimage/{{ $food->image }}" width="200">

                    </div>



                    <div class="form-group">

                        <label>Change Image</label>

                        <input type="file" name="image" class="form-control">

                    </div>



                    <button class="btn btn-success">

                        Update Food

                    </button>
                    <a href="{{ url('/view_food') }}" class="btn btn-secondary">
                        Back
                    </a>


                </form>


            </div>

        </div>

    </div>


    @include('admin.script')


</body>

</html>
