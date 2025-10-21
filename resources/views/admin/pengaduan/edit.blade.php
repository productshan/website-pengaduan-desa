@include('admin.layout.header')
<!-- Begin Page Content -->
<div class="container-fluid">


    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Verifikasi Data Pengaduan Masyarakat</h6>
        </div>
        <div class="card-body">
            <h5 class="card-title">Verifikasi Pengaduan</h5>
          
            <!-- Horizontal Form -->
            <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST">
                @csrf
                @method('PUT') <!-- Menandakan bahwa ini adalah metode PUT -->

                <div class="form-group">
                    <label for="status">Status Pengaduan</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="pending" {{ $pengaduan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary mt-2">Update</button>
            </form>





        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->
    @include('admin.layout.footer')