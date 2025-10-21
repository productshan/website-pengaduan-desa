@php
use Illuminate\Support\Str;
@endphp
@include('masyarakat.layout.header')
@auth
@section('content')
<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Halaman Data Pengaduan</h1>
        <a href="{{ route('pengaduan.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus fa-sm text-white-50"></i> Tambah Data Pengaduan</a>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pengaduan</h6>
        </div>
        @if(session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
        @endif
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Deskripsi</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Gambar</th> <!-- Kolom untuk gambar -->

                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengaduan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ Str::limit(strip_tags($item->deskripsi), 100, '...') }}</td>
                            <td>{{$item->kategori->nama_kategori ?? '..'}}</td>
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
@include('masyarakat.layout.footer')