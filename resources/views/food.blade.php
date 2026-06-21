<section class="section" id="menu">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="section-heading">
                    <h6>Our Menu</h6>
                    <h2>Our selection of delicious foods</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="menu-item-carousel">
        <div class="col-lg-12">
            <div class="owl-menu-item owl-carousel">

                @foreach ($data as $item)
                    <form action="{{ url('add_cart', $item->id) }}" method="POST">
                        @csrf



                        <div class="item">

                            <div style="background-image: url('/foodimage/{{ $item->image }}');" class="card">

                                <div class="price">
                                    <h6>${{ $item->price }}</h6>
                                </div>

                                <div class="info">
                                    <h1 class="title">{{ $item->title }}</h1>

                                    <p class="description">
                                        {{ $item->description }}
                                    </p>

                                    <div class="main-text-button">
                                        <div class="scroll-to-section">
                                            <a href="#reservation">
                                                Make Reservation
                                                <i class="fa fa-angle-down"></i>
                                            </a>
                                        </div>
                                    </div>

                                </div>

                            </div>


                            <input type="number" name="quantity" value="1" min="1" width="80px">

                            <input type="submit" value="Add To Cart" class="btn btn-danger">

                        </div>
                    </form>
                @endforeach

            </div>
        </div>
    </div>
</section>
