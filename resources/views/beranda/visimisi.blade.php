@include('beranda.header')
<section class="section-one">
        <div class="page-img-header" id="about-bg">
            <div class="container">
                <h1 class="img-header-text fade_down">About Us</h1>
                <div class="breadcrumb-group fade_up">
                    <a href="/">HOME / </a>
                    <a href="#"> Visi Misi Desa</a>
                </div>
            </div>
        </div>
    </section>
    <!-- ====================================== Section Two ===================================== -->
    <section class="section-two">
        <div class="container">
            <div class="quality-main about-qulity-main fade_down">
                <p class="quality">Visi Misi Desa</p>
            </div>
            <div class="row">
            @if($visimisi)
                <div class="col-xxl-6 col-xl-6 col-lg-6">
                    <h2 class="handyman-text fade_down">{{ $visimisi->judul }}</h2>
                    <div class="about-sec-img-main">
                    @if($visimisi->gambar)
                <img src="{{ asset('storage/' . $visimisi->gambar) }}" alt="Gambar Sejarah" width="400">
            @endif
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-6 col-lg-6">
                    <p class="fusce fade_down">{!! $visimisi->deskripsi !!}.
                    </p>
                    
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </section>
    



@include('beranda.footer')