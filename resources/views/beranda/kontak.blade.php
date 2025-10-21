@include('beranda.header')
<section class="section-one">
    <div class="page-img-header" id="about-bg">
        <div class="container">
            <h1 class="img-header-text fade_down">Kontak Kami</h1>
            <div class="breadcrumb-group fade_up">
                <a href="index.html">HOME / </a>
                <a href="#">Kontak Kami</a>
            </div>
        </div>
    </div>
</section>
<!-- ====================================== Section Eight ===================================== -->
<section class="section-eight">
    <div class="container">
        <div class="row">
            <div class="quality-main about-qulity-main fade_down">
                <p class="quality">HUBUNGI KAMI</p>
            </div>
            <h2 class="handyman-text handyman-services project-page-heading fade_down">Saran & Masukan
            </h2>
            <div class="col-xxl-6 col-xl-6 col-lg-6">
                <p class="fusce malesuada tellus fade_down mt-0">Berikan saran dan masukan kalian kepada desa pangestu.
                </p>
                <div class="contact-head-main">
                    <div class="head-phone-white-main contact-deatils-head">
                        <div class="headphone-white">
                            <img src="{{ asset('landing/assets/images/svg/headphone-white.svg')}}" alt="headphone-white">
                        </div>
                        <div>
                            <p class="CallUs">Telpon Kami</p>
                            <a href="tel:+62 812-8245-2051" class="CallUs-phone">
                                <p>+62 812-8245-2051</p>
                            </a>
                        </div>
                    </div>
                    <div class="head-phone-white-main contact-deatils-head">
                        <div class="headphone-white">
                            <img src="{{ asset('landing/assets/images/svg/email-White.svg')}}" alt="email-White">
                        </div>
                        <div>
                            <p class="CallUs">Email Kami</p>
                            <a href="mailto:desapangestu@desa.com" class="CallUs-phone">
                                <p>desapangestu@desa.com</p>
                            </a>
                        </div>
                    </div>
                    <div class="head-phone-white-main contact-deatils-head">
                        <div class="headphone-white">
                            <img src="{{ asset('landing/assets/images/svg/loaction-white.svg')}}" alt="loaction-white">
                        </div>
                        <div>
                            <p class="CallUs">Alamat Kami</p>
                            <p class="CallUs-phone">Kec. Makarti Jaya, Kab. Banyuasin Sumatera Selatan, Kode POS : 30972</p>
                        </div>
                    </div>
                </div>
                <div class="home-media-icon-main-head" id="conat-media-icon-main-head">
                    <a href="https://www.facebook.com">
                        <div class="home-media-icon-main">
                            <img src="{{ asset('landing/assets/images/svg/facebook.svg')}}" alt="home-fb-icon">
                        </div>
                    </a>
                    <a href="https://x.com">
                        <div class="home-media-icon-main">
                            <img src="{{ asset('landing/assets/images/svg/twiiter.svg')}}" alt="home-tw-icon">
                        </div>
                    </a>
                    <a href="https://www.instagram.com">
                        <div class="home-media-icon-main">
                            <img src="{{ asset('landing/assets/images/svg/insta.svg')}}" alt="home-insta-icon">
                        </div>
                    </a>
                    <a href="https://www.linkedin.com">
                        <div class="home-media-icon-main">
                            <img src="{{ asset('landing/assets/images/svg/linkdien.svg')}}" alt="home-be-icon">
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="col-xxl-6 col-xl-6 col-lg-6">
            @if(session('success'))
            <script>
                Swal.fire({icon: 'success',title: 'Berhasil!',});
            </script>
            @endif

            @if(session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
               
                });
            </script>
            @endif
                <div class="search-box-main" id="contact-page-form">
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="search-input">
                            <input type="text" placeholder="Masukan Nama*" id="name" name="name">
                        </div>
                        <div class="search-input">
                            <input type="text" placeholder="Masukan Nomor Telepon*" id="phone" name="phone">
                        </div>
                        <div class="search-input">
                            <input type="email" placeholder="Masukan Email Anda*" id="email" name="email" >
                        </div>
                        <div class="search-input">
                            <textarea placeholder="Isi Pesan Disini..." id="message" name="message"></textarea>
                        </div>

                        <div class="Submit mb-0">
                            <button type="submit" class="btn-main btn2">Contact Us
                                <span class="arrow-section">
                                    <img class="arrow" src="{{ asset('landing/assets/images/svg/right-arrow-svg.svg')}}"
                                        alt="right-arrow-svg">
                                </span>
                                <div class="btn-box-left btn2"></div>
                                <div class="btn-box-right btn2"></div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ====================================== Section Nine ===================================== -->
<section class="map-section">
    <h2 class="d-none">hidden</h2>
    <div class="curved-section">
    <iframe class="map-iframe" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31886.892387978885!2d104.92125!3d-2.5519224499999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b5a3e78eea0bb%3A0x4db2ab7d8805f7e2!2sPengestu%2C%20Kec.%20Makarti%20Jaya%2C%20Kab.%20Banyuasin%2C%20Sumatera%20Selatan!5e0!3m2!1sid!2sid!4v1735866358144!5m2!1sid!2sid" 
       allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        
    </div>
</section>
<!-- 
<section class="installation-section pt-0">
    <div class="container">
        <div class="row faq-sec-Row">
            <div class="col-xxl-6 col-xl-6 col-lg-6 installation-img-group">
                <img class="installation-img1 img-animation-style4 reveal"
                    src="{{ asset('landing/assets/images/home-page/installation-img1.jpg')}}" alt="installation-img1">
                <img class="installation-img2 img-animation-style2 reveal" src="{{ asset('landing/assets/images/home-page/installation-img2.jpg')}}"
                    alt="installation-img2">
                <div class="yerOfExperi">
                    <h2>12+</h2>
                    <p>Years of Experience</p>
                </div>
            </div>
            <div class="col-xxl-6 col-xl-6 col-lg-6">
                <div class="quality-main about-qulity-main fade_down">
                    <p class="quality">REPAIR & INSTALLATION</p>
                </div>
                <h2 class="handyman-text fade_down">Frequently asked questions</h2>
                <p class="fusce fade_down">Feugiat cursus et morbi sit nunc varius. Tristique pharetra tortor
                    ultrices accumsan egestas ullamcorper varius quam sit velit donec eu.
                </p>
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                How often should I have my plumbing inspected?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Donec massa sapien faucibus et molestie ac. Sed blandit libero volutpat sed cras
                                ornare arcu. Vulputate mi sit amet mauris. Integer enim neque volutpat ac tincidunt.
                                Augue neque gravida in fermentum et sollicitudin.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                How do I choose the right masonry contractor?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Donec massa sapien faucibus et molestie ac. Sed blandit libero volutpat sed cras
                                ornare arcu. Vulputate mi sit amet mauris. Integer enim neque volutpat ac tincidunt.
                                Augue neque gravida in fermentum et sollicitudin.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                What are some signs that masonry work needs repair?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Donec massa sapien faucibus et molestie ac. Sed blandit libero volutpat sed cras
                                ornare arcu. Vulputate mi sit amet mauris. Integer enim neque volutpat ac tincidunt.
                                Augue neque gravida in fermentum et sollicitudin.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                What should I do if my toilet is constantly running?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Donec massa sapien faucibus et molestie ac. Sed blandit libero volutpat sed cras
                                ornare arcu. Vulputate mi sit amet mauris. Integer enim neque volutpat ac tincidunt.
                                Augue neque gravida in fermentum et sollicitudin.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed mb-0" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                Do you offer eco-friendly or sustainable options for your services?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Donec massa sapien faucibus et molestie ac. Sed blandit libero volutpat sed cras
                                ornare arcu. Vulputate mi sit amet mauris. Integer enim neque volutpat ac tincidunt.
                                Augue neque gravida in fermentum et sollicitudin.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
 -->

@include('beranda.footer')