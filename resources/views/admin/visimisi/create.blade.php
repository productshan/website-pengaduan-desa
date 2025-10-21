@include('admin.layout.header')
<!-- Begin Page Content -->
<div class="container-fluid">


    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Petugas</h6>
        </div>
        <div class="card-body">
            <h5 class="card-title">Tambah Data Petugas</h5>

            <!-- Horizontal Form -->
            <form action="{{ route('sejarah.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="name">Judul</label>
                    <input type="text" name="judul" class="form-control" id="judul" required>
                </div>

                <div class="form-group">
                    <label for="email">Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control" id="deskripsi" required>
                </div>

                <div class="form-group">
                    <label for="phone">Gambar</label>
                    <input type="file" name="gambar" class="form-control" id="gambar" accept="image/*">
                </div>
               
                <button type="submit" class="btn btn-primary mt-2">Simpan</button>
            </form>





        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
    @include('admin.layout.footer')