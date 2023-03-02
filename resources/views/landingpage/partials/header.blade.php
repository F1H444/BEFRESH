<header class="header">
    <div class="header__top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header__top__inner">
                        <div class="header__top__left">
                            <ul>
                                @guest
                                    <li><a href="/login" class="btn text-light fw-bold"
                                            style="background-color: #dda5a5;">Login</a></li>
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
                                    <li><a href="/profile-user" class="btn text-dark">Profil</a></li>
                                @endauth
                            </ul>
                        </div>
                        <div class="header__logo">
                            <a href="/"><img src="{{ asset('assets/img/logobakery1.png') }}" width="120px"
                                    height="72px" alt=""></a>
                        </div>
                        <div class="header__top__right">
                            <div class="header__top__right__cart">
                                <a href="/cart"><img src="{{ asset('assets/img/icon/cart.png') }}" alt="">
                                </a>
                                @if (isset(auth()->user()->id))
                                    <span class="top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ App\Models\Keranjang::where('user_id', auth()->user()->id)->count() }}
                                    </span>
                                @endif
                            </div>
                            <a href="/pesanan" class="text-dark">
                                <i class="fa fa-list-alt ms-3" style="font-size: 30px; transform:translateY(8px)"
                                    aria-hidden="true"></i>
                            </a>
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
                        <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="/">Beranda</a></li>
                        <li class="{{ Request::is('about') ? 'active' : '' }}"><a href="/about">Tentang Kami</a></li>
                        <li class="{{ Request::is('shop') ? 'active' : '' }}"><a href="/shop">Belanja</a></li>

                        {{-- <li><a href="./blog.html">Blog</a></li>
                        <li><a href="./contact.html">Contact</a></li> --}}
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>
