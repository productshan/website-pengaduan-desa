@include('admin.layout.header')
<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Halaman Data Visi Misi</h1>
      
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Visi Misi</h6>
        </div>
        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
              
                });
            </script>
            @endif

            @if(session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
          
                });
            </script>
            @endif
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Gambar</th>

                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($visimisi as $item)
                        <tr>
                            <td> {{ $no++ }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{!! strip_tags($item->deskripsi) !!}</td>
                            <td> @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="Gambar Sejarah" width="200">
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('visimisi.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
@include('admin.layout.footer')