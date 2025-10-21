@include('masyarakat.layout.header')
@auth
<!-- End of Topbar -->
@if(session('swal'))
        <script>
            Swal.fire({
                title: "{{ session('swal.title') }}",
                text: "{{ session('swal.text') }}",
                icon: "{{ session('swal.icon') }}",
            });
        </script>
    @endif
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
      
    </div>
<div class="row">


    <div class="col-lg-12 mb-4">

        <!-- Illustrations -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Selamat Datang</h6>
            </div>
            <div class="card-body">
                
                <p>Terima Kasih untuk {{ Auth::user()->name }}! Telah Melakukan pengaduan ke desa pangestu untuk menu pengaduan silakan di klik halaman pengaduan yang tertera dibawah menu dashboard</p>
             
            </div>
        </div>



    </div>
</div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
@endauth
@guest
<h1>Silakan login untuk mengakses dashboard</h1>
@endguest
@include('masyarakat.layout.footer')