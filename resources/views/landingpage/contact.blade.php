@extends('landingpage.layouts.main')
@section('container')
    <!-- Contact Section Begin -->
    <section class="contact spad">
        <div class="container">
            @if (session('berhasil'))
                <div class="alert alert-success mb-3 col-lg-12" role="alert">
                    {{ session('berhasil') }}
                </div>
            @endif
            <div class="contact__address">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="contact__address__item p-5 rounded" style="background-color: rgb(229, 242, 248)">
                            <h6>Manvey Bakery Store Surabaya</h6>
                            <ul>
                                <li class="row align-items-center">
                                    <i class="fa fa-map-marker col-lg-2" aria-hidden="true" style="font-size: 40px"></i>
                                    <p class="col-lg-10">Tandes Lor 3 No 2, Tandes, Surabaya</p>
                                </li>
                                <li class="row align-items-center">
                                    <i class="fa fa-whatsapp col-lg-2" aria-hidden="true" style="font-size: 32px"></i>
                                    <p class="col-lg-10">+62821 4355 4927</p>
                                </li>
                                <li class="row align-items-center">
                                    <i class="fa fa-envelope col-lg-2" aria-hidden="true" style="font-size: 30px"></i>
                                    <p class="col-lg-10">ManveyBakery@gmail.com</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-8
                                        col-md-6 col-sm-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="fw-bold text-black">Contact Us</h3>
                            </div>
                            <div class="card-body">
                                <div class="contact__form">
                                    <form action="/contact" method="post">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <input type="text" placeholder="Name" name="nama">
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="email" placeholder="Email" name="email">
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="number" placeholder="No. Handphone" name="no_hp">
                                            </div>
                                            <div class="col-lg-12">
                                                <textarea placeholder="Message" name="pesan"></textarea>
                                            </div>
                                        </div>

                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="site-btn">Send Us</button>
                            </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
    <!-- Contact Section End -->
@endsection
