@extends('landingpage.layouts.main')
@section('container')

<!-- Contact Section Begin -->
<section class="contact spad">
    <div class="container">
        <div class="map">
            <div class="container">
                <div class="row d-flex justify-content-center">
                    {{-- <div class="col-lg-4 col-md-7">
                        <div class="map__inner">
                            <h6>COlorado</h6>
                            <ul>
                                <li>1000 Lakepoint Dr, Frisco, CO 80443, USA</li>
                                <li>Sweetcake@support.com</li>
                                <li>+1 800-786-1000</li>
                            </ul>
                        </div>
                    </div> --}}
                </div>
            </div>
            
        </div>
        <div class="contact__address">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="contact__address__item">
                        <h6>Manvey Bakery Store Surabaya</h6>
                        <ul>
                            <li>
                                <span class="icon_pin_alt"></span>
                                <p>Tandes Lor 3 No 2, Tandes, Surabaya</p>
                            </li>
                            <li><span class="icon_headphones"></span>
                                <p>+62821 4355 4927</p>
                            </li>
                            <li><span class="icon_mail_alt"></span>
                                <p>ManveyBakery@gmail.com</p>
                            </li>
                        </ul>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="contact__text">
                    <h3>Contact us</h3>
                    <ul>
                        <li>Layanan akan tersedia pada :</li>
                        <li>Senin-Jumat: 07.00 - 22.00</li>
                        <li>Sabtu-Minggu: 09.00 - 17.00</li>
                    </ul>
                    <img src="assets/img/cake-piece.png" alt="">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contact__form">
                    <form action="#">
                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" placeholder="Name">
                            </div>
                            <div class="col-lg-6">
                                <input type="text" placeholder="Email">
                            </div>
                            <div class="col-lg-12">
                                <textarea placeholder="Message"></textarea>
                                <button type="submit" class="site-btn">Send Us</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact Section End -->
@endsection