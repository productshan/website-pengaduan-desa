@include('admin.layout.header')
<!-- Begin Page Content -->
<div class="container-fluid">


    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Petugas</h6>
        </div>
          <div class="card-body">
            <h5 class="card-title">Update Data Petugas</h5>

            <!-- Horizontal Form -->
            <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" class="form-control" id="name" value="{{ $user->name }}" required>
            </div>
            <div class="form-group">
                <label for="email">NIK</label>
                <input type="number" name="nik" class="form-control" id="nik" value="{{ $user->nik }}" required>
            </div>
            <div class="form-group">
                <label for="email">Alamat</label>
                <input type="text" name="alamat" class="form-control" id="emaalamatil" value="{{ $user->alamat }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" id="email" value="{{ $user->email }}" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" name="phone" class="form-control" id="phone" value="{{ $user->phone }}">
            </div>
            <div class="form-group">
                <label for="phone">Password</label>
                <input type="text" name="password" class="form-control" id="password">
                <small>*isi Jika Ingin Mengubah</small>
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select name="role" class="form-control" id="role" required>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-2">Update</button>
        </form>
          




</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
@include('admin.layout.footer')