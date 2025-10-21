@include('beranda.header')
<section class="section-one">
    <div class="page-img-header" id="about-bg">
        <div class="container">
            <h1 class="img-header-text fade_down">Pemerintahan Desa</h1>
            <div class="breadcrumb-group fade_up">
                <a href="/">HOME / </a>
                <a href="#"> Pemerintahan Desa</a>
            </div>
        </div>
    </div>
</section>
<section class="section-eight">
    <div class="container">

        <div class="row ourTeam-Row team-page-row mt-0">
                @foreach($pemerintahan as $p)
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 ourTeam-Col">
                    <center>
                    <div class="card">
                    <div class="team-img-container">
                        <img class="team-img" src="{{ Storage::url($p->gambar) }}" alt="team-img1">
                        <h4>{{ $p->nama }}</h4>
                        <p>{{ $p->jabatan }}</p>
                    </div>
                    </div>
                    </center>
                </div>
                @endforeach
        </div>
       
    </div>
</section>




@include('beranda.footer')