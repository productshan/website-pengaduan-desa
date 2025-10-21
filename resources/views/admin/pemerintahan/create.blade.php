@include('admin.layout.header')
<!-- Begin Page Content -->
<div class="container-fluid">


    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pemerintahan Desa</h6>
        </div>
        <div class="card-body">
            <h5 class="card-title">Tambah Data Pemerintahan Desa</h5>

            <!-- Horizontal Form -->
            <form action="{{ route('pemerintahan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div>
                    <label for="nama">Nama:</label>
                    <input type="text" class="form-control" name="nama" id="nama" required>
                </div>

                <div>
                    <label for="jabatan">Jabatan:</label>
                    <input type="text" class="form-control" name="jabatan" id="jabatan" required>
                </div>

                <div>
                    <label for="gambar">Gambar:</label>
                    <input type="file" class="form-control" name="gambar" id="gambar" accept="image/*">
                </div>

            
            <button type="submit" class="btn btn-primary mt-2">Simpan</button>
            </form>





        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
    @include('admin.layout.footer')