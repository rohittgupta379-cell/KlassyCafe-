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

            @include('admin.header')

            <div class="card">
                <div class="card-body">
                    <h4>Restaurant Admin Dashboard</h4>
                    <p>Welcome {{ Auth::user()->name }}</p>
                </div>
            </div>

        </div>
    </div>

</div>

@include('admin.script')

</body>
</html>