@include('beranda.header')
<section class="section-one">
        <div class="page-img-header" id="about-bg">
            <div class="container">
                <h1 class="img-header-text fade_down">Sejarah Desa</h1>
                <div class="breadcrumb-group fade_up">
                    <a href="/">HOME / </a>
                    <a href="#"> Profil Desa</a>
                </div>
            </div>
        </div>
    </section>
    <!-- ====================================== Section Two ===================================== -->
    <section class="section-two">
        <div class="container">
            <div class="quality-main about-qulity-main fade_down">
                <p class="quality">Profil Desa</p>
            </div>
            <div class="row">
            @if($sejarah)
                <div class="col-xxl-6 col-xl-6 col-lg-6">
                    <h2 class="handyman-text fade_down">{{ $sejarah->judul }}</h2>
                    <div class="about-sec-img-main">
                    @if($sejarah->gambar)
                <img src="{{ asset('storage/' . $sejarah->gambar) }}" alt="Gambar Sejarah" width="400">
            @endif
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-6 col-lg-6">
                    <p class="fusce fade_down">{!! $sejarah->deskripsi !!}.
                    </p>
                    
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </section>
    



@include('beranda.footer')