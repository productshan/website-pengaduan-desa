@include('admin.layout.header')
<!-- Begin Page Content -->
<div class="container-fluid">


    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pengaduan Desa</h6>
        </div>
        <div class="card-body">
            <h5 class="card-title">Laporan Perbulan Pengaduan</h5>

            <!-- Horizontal Form -->
            <form action="/admin/laporan/generate" method="POST" enctype="multipart/form-data" target="_blank">
                @csrf
                <div>
                    <label for="bulan">Bulan:</label>
                    <select name="bulan" id="bulan" required class="form-control">
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>

                <div>
                    <label for="tahun">Tahun:</label>
                    <input type="number" name="tahun" id="tahun" value="{{ date('Y') }}" required class="form-control">
                </div>


                <button type="submit" class="btn btn-primary mt-2">Cetak Data</button>
            </form>





        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
    @include('admin.layout.footer')