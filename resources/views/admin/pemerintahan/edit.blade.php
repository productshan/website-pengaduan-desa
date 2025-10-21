@include('admin.layout.header')
<!-- Begin Page Content -->
<div class="container-fluid">


    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Visi Misi</h6>
        </div>
        <div class="card-body">
            <h5 class="card-title">Update Data Visi Misi</h5>

            <!-- Horizontal Form -->
            <form action="{{ route('pemerintahan.update', $pemerintahan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Menandakan bahwa ini adalah metode PUT -->

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $pemerintahan->nama) }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Deksripsi</label>
                    <input type="text" name="jabatan" id="jabatan" class="form-control" value="{{ old('jabatan', $pemerintahan->jabatan) }}" required>
                 
                </div>

                <div class="form-group">
                    <label for="phone">Gambar</label>
                    <input type="file" name="gambar" id="gambar" accept="image/*" class="form-control" required>
                </div>
                @if($pemerintahan->gambar)
                <img src="{{ asset('storage/' . $pemerintahan->gambar) }}" alt="Gambar visimisi" width="200"><br><br>
                <small>Gambar sebelumnya</small><br><br>
                @endif

                <button type="submit" class="btn btn-primary mt-2">Update</button>
            </form>





        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
    @include('admin.layout.footer')