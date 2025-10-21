@include('admin.layout.header')
<!-- Begin Page Content -->
<div class="container-fluid">


    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Sejarah</h6>
        </div>
        <div class="card-body">
            <h5 class="card-title">Update Data Sejarah</h5>

            <!-- Horizontal Form -->
            <form action="{{ route('sejarah.update', $sejarah->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Menandakan bahwa ini adalah metode PUT -->

                <div class="form-group">
                    <label for="name">Judul</label>
                    <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $sejarah->judul) }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Deksripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" cols="50" class="form-control" required >{{ old('deskripsi', $sejarah->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="phone">Gambar</label>
                    <input type="file" name="gambar" id="gambar" accept="image/*" class="form-control">
                </div>
                @if($sejarah->gambar)
                <img src="{{ asset('storage/' . $sejarah->gambar) }}" alt="Gambar Sejarah" width="200"><br><br>
                <small>Gambar sebelumnya</small><br><br>
                @endif

                <button type="submit" class="btn btn-primary mt-2">Update</button>
            </form>





        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
    @include('admin.layout.footer')