<header class="header">
    <div class="header__top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header__top__inner">
                        <div class="header__top__left">
                            <ul>
                                
                                @guest    
                                    <li><a href="/login">Sign in</a> <span class="arrow_carrot-down"></span></li>
                                @endguest
                                @auth
                                <li>
                                    <form action="/logout" method="post">
                                        @csrf
                                        <button type="submit" class="dropdown-item" data-toggle="modal">
                                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                            Logout
                                        </button>
                                    </form> 
                                </li>
                                <li><a href="/profile-user" class="btn text-dark">Profile</a></li>
                                @endauth
                            </ul>
                        </div>
                        <div class="header__logo">
                            <a href="/"><img src="{{ asset('assets/img/logobakery1.png') }}" width="120px" height="72px" alt=""></a>
                        </div>
                        <div class="header__top__right">
                            <div class="header__top__right__links">
                                <a href="#" class="search-switch"><img src="assets/img/icon/search.png" alt=""></a>
                                <a href="/whishlist"><img src="assets/img/icon/heart.png" alt=""></a>
                            </div>
                            <div class="header__top__right__cart">
                                <a href="#"><img src="assets/img/icon/cart.png" alt=""> <span>0</span></a>
                                <div class="cart__price">Cart: <span>$0.00</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="canvas__open"><i class="fa fa-bars"></i></div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <nav class="header__menu mobile-menu">
                    <ul>
                        <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="/">Home</a></li>
                        <li class="{{ Request::is('about') ? 'active' : '' }}"><a href="/about">About</a></li>
                        <li class="{{ Request::is('shop') ? 'active' : '' }}"><a href="/shop">Shop</a></li>
                        <li class="{{ Request::is('contact') ? 'active' : '' }}"><a href="/contact">Contact</a></li>
                        <li><a href="#">Pages</a>
                            <ul class="dropdown">
                                <li><a href="/detail">Shop Details</a></li>
                                <li><a href="/cart">Shoping Cart</a></li>
                                <li><a href="/checkout">Check Out</a></li>
                                <li><a href="/whishlist">Wishlist</a></li>
                            </ul>
                        </li>
                        {{-- <li><a href="./blog.html">Blog</a></li>
                        <li><a href="./contact.html">Contact</a></li> --}}
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>