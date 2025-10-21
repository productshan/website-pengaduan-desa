@php
use Illuminate\Support\Str;
@endphp
@include('petugas.layout.header')
@auth
@section('content')
<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Halaman Data Pengaduan</h1>

    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pengaduan</h6>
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
                            <th>Nama Pengadu</th>
                            <th>Alamat Pengadu</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Gambar</th> <!-- Kolom untuk gambar -->
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengaduanPetugas as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->masyarakat->name }}</td> <!-- Mengambil nama masyarakat -->
                            <td>{{ $item->masyarakat->alamat ?? '-' }}</td> <!-- Mengambil nama masyarakat -->
                            <td>{{ $item->kategori->nama_kategori ?? '...'}}</td>
                            <td>{{ Str::limit(strip_tags($item->deskripsi), 100, '...') }}</td>
                            <td>
                                @php
                                $status = strtolower($item->status);
                                $color = match($status) {
                                'pending' => 'warning',
                                'proses' => 'info',
                                'selesai' => 'success',
                                default => 'secondary'
                                };
                                @endphp

                                <span class="badge badge-{{ $color }} text-capitalize px-3 py-2">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>{{ $item->created_at->format('d-m-Y H:i:s') }}</td> <!-- Menampilkan waktu dibuat -->

                            <td>
                                @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="Gambar Pengaduan" width="100">
                                @else
                                <span>Tidak ada gambar</span>
                                @endif
                            </td>
                            <td>
                                <!-- <a href="https://wa.me/{{ $item->masyarakat->phone }}?text=Terima%20kasih%20telah%20melakukan%20pengaduan%20masyarakat" target="_blank" class="btn btn-warning btn-sm"><i class="fa-brands fa-whatsapp"></i></a> -->
                                <a href="{{ route('petugas.pengaduan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('petugas.pengaduan.destroy', $item->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?')">Hapus</button>
                                </form>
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
@endauth
@guest
<h1>Silakan login untuk mengakses dashboard</h1>
@endguest
@include('petugas.layout.footer')