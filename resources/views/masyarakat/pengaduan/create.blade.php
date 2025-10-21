@include('masyarakat.layout.header') @auth @section('content')
<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Tambah Pengaduan</h6>
            <a href="{{ route('pengaduan.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            {{-- Pesan Error --}}
            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Form Tambah Pengaduan --}}
            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                {{-- ID Masyarakat --}}
                <input type="hidden" name="masyarakat_id" value="{{ Auth::user()->id }}">

                {{-- Kategori Pengaduan --}}
                <div class="form-group mb-3">
                    <label for="kategori_id" class="form-label">Kategori Pengaduan</label>
                    <select name="kategori_id" id="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $item)
                        <option value="{{ $item->id }}" {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi Pengaduan --}}
                <div class="form-group mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi Pengaduan</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Tuliskan detail pengaduan Anda..." required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Upload Gambar --}}
                <div class="form-group mb-4">
                    <label for="gambar" class="form-label">Upload Gambar (Opsional)</label>
                    <input type="file" class="form-control @error('gambar') is-invalid @enderror"
                        name="gambar" id="gambar" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
                    @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Simpan --}}
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Pengaduan
                </button>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->
@endauth

@guest
<div class="container text-center py-5">
    <h3>Silakan login untuk mengakses halaman pengaduan.</h3>
    <a href="{{ route('login') }}" class="btn btn-primary mt-3">Login Sekarang</a>
</div>
@endguest

@include('masyarakat.layout.footer')