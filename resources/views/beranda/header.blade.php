<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Pangestu - Home</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('landing/assets/images/svg/plg.png')}}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/swap.css')}}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/magnific-popup.min.css')}}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/slick.css')}}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('landing/assets/css/media_query.css')}}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>
    <!-- ====================================== Preloader ===================================== -->
    <div class="page-loader">
        <img src="{{ asset('landing/assets/images/home-page/loader.gif')}}" alt="loader">
        <div class="loading">
            <span>D</span>
            <span>E</span>
            <span>S</span>
            <span>A</span>
            <span>P</span>
            <span>A</span>
            <span>N</span>
            <span>G</span>
            <span>E</span>
            <span>S</span>
            <span>T</span>
            <span>U</span>
        </div>
    </div>
    <!-- ====================================== Header ===================================== -->
    <header class="header">
        <div class="small-header">
            <div class="container small-header-sub-main">
                <div class="small-header-sub">
                    <a href="mailto:contact@home.rakshak.com">
                        <p><img src="{{ asset('landing/assets/images/svg/email.svg')}}" alt="email"> desapangestu@desa.com</p>
                    </a>
                    <p><img src="{{ asset('landing/assets/images/svg/location.svg')}}" alt="location"> Kec. Makarti Jaya, Kab. Banyuasin Sumatera Selatan, Kode POS : 30972</p>
                </div>
                <div class="small-header-media-main">
                    <a href="https://www.facebook.com">
                        <img src="{{ asset('landing/assets/images/svg/facebook.svg')}}" alt="facebook">
                    </a>
                    <a href="https://x.com">
                        <img src="{{ asset('landing/assets/images/svg/twiiter.svg')}}" alt="twiiter">
                    </a>
                    <a href="https://www.instagram.com">
                        <img src="{{ asset('landing/assets/images/svg/insta.svg')}}" alt="insta">
                    </a>
                    <a href="https://www.linkedin.com">
                        <img src="{{ asset('landing/assets/images/svg/linkdien.svg')}}" alt="linkdien">
                    </a>
                </div>
            </div>
        </div>
        <div class="container header-sub">
            <div class="logo">
                <a href="/"><img src="{{ asset('landing/assets/images/svg/plg.svg')}}" alt="logo"></a>
            </div>
            <div class="menuOverlay"></div>
            <nav class="menu">
                <div class="side-menu-logo">
                    <a href="index.html"><img src="{{ asset('landing/assets/images/svg/footer-logo1.svg')}}" alt="logo"></a>
                    <button class="close-menu d-none"><img src="{{ asset('landing/assets/images/svg/x.svg')}}" alt="x"></button>
                </div>
                <ul class="menu-list">
                    <li class="active-home">
                        <a class="conta-home" href="/">Home</a>
                    </li>
                    <li class="conta-home"><a href="{{ route('profildesa') }}">Profil Desa</a></li>
                    <li class="wrapper wrapper-men">
                        <a class="menu-dropdown menu-text" href="javascript:void(0)">Pemerintahan
                            <img class="arrow-icon-menu" src="{{ asset('landing/assets/images/svg/down-arrow.svg')}}" alt="down-arrow">
                        </a>
                        <div class="menu-ul-list">
                            <div class="menu-ul-list-d">
                                <ul>
                                    <li><a class="submenu-link" href="{{ route('pemerintahandesa') }}">Pemerintahan Desa</a></li>
                                    <li><a class="submenu-link" href="{{ route('visimisi') }}">Visi Misi Desa</a></li>



                                </ul>

                            </div>
                        </div>
                    </li>
                    <!--
                    <li class="wrapper wrapper-men">
                        <a class="menu-dropdown menu-text" href="javascript:void(0)">Services
                            <img class="arrow-icon-menu" src="{{ asset('landing/assets/images/svg/down-arrow.svg')}}" alt="down-arrow">
                        </a>
                        <div class="menu-ul-list">
                            <div class="menu-ul-list-d">
                                <ul>
                                    <li><a class="submenu-link" href="services.html">Services</a></li>
                                    <li><a class="submenu-link" href="plumbing-service.html">Plumbing Service</a></li>
                                    <li><a class="submenu-link" href="roofing-service.html">Roofing Service</a></li>
                                    <li><a class="submenu-link" href="carpentry-service.html">Carpentry Service</a></li>
                                    <li><a class="submenu-link" href="cleaning-service.html">Cleaning Service</a></li>
                                    <li><a class="submenu-link" href="AirCondition-service.html">Air Condition
                                            Service</a></li>
                                    <li><a class="submenu-link" href="painting-service.html">Painting Service</a></li>
                                    <li><a class="submenu-link" href="electrical-service.html">Electrical Service</a>
                                    </li>
                                    <li><a class="submenu-link" href="solar-service.html">Solar Service</a></li>
                                    <li><a class="submenu-link" href="welding-service.html">Welding Service</a></li>
                                </ul>
                                <img src="{{ asset('landing/assets/images/home-page/image-Photo2.png')}}" alt="image-Photo2">
                            </div>
                        </div>
                    </li>

-->
                    <li class="conta-home"><a href="{{ route('kontak') }}">Kontak Kami</a></li>
                    <li class="conta-home"><a href="{{ route('login') }}">Login / Daftar</a></li>
                </ul>
                <div class="side-menu-footer">
                    <a href="https://www.facebook.com">
                        <img src="{{ asset('landing/assets/images/svg/facebook.svg')}}" alt="home-fb-icon">
                    </a>
                    <a href="https://x.com">
                        <img src="{{ asset('landing/assets/images/svg/twiiter.svg')}}" alt="home-tw-icon">
                    </a>
                    <a href="https://www.instagram.com">
                        <img src="{{ asset('landing/assets/images/svg/insta.svg')}}" alt="home-insta-icon">
                    </a>
                    <a href="https://www.linkedin.com">
                        <img src="{{ asset('landing/assets/images/svg/linkdien.svg')}}" alt="home-be-icon">
                    </a>
                </div>
            </nav>
            <div class="contact">
                <div class="icon">
                    <img src="{{ asset('landing/assets/images/svg/headphone.svg')}}" alt="headphone">
                </div>
                <div class="call-info">
                    <p>Hubungi Kami</p>
                    <a href="tel:+62 812-8245-2051">+62 812-8245-2051</a>
                </div>
            </div>
            <button class="menu-toggle"><img src="{{ asset('landing/assets/images/svg/menu.svg')}}" alt="menu"></button>
        </div>
    </header>