<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Desa Pangestu - Register</title>

    <!-- Custom fonts for this template-->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        /* Styling untuk alert sukses */
        .alert {
            padding: 15px;
            background-color: #4CAF50;
            /* Hijau */
            color: white;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">

                    <div class="col-lg-12">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Daftar Disini!</h1>
                            </div>
                            @if(session('swal'))
                            <script>
                                Swal.fire({
                                    title: "{{ session('swal.title') }}",
                                    text: "{{ session('swal.text') }}",
                                    icon: "{{ session('swal.icon') }}",
                                });
                            </script>
                            @endif
                            <form action="{{ route('masyarakat.register') }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <input type="number" name="nik" class="form-control form-control-user" id="nik"
                                        placeholder="Masukan NIK/SIM Anda" value="{{ old('nik') }}">
                                    @error('nik')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="text" name="name" class="form-control form-control-user" id="name"
                                        placeholder="Masukan Nama Anda" value="{{ old('name') }}">
                                    @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="text" name="phone" class="form-control form-control-user" id="phone"
                                        placeholder="Masukan No HP Anda" value="{{ old('phone') }}">
                                    @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="text" name="alamat" class="form-control form-control-user" id="alamat"
                                        placeholder="Masukan Alamat Anda" value="{{ old('alamat') }}">
                                    @error('alamat')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user" name="email" id="email"
                                        placeholder="Masukan Email Anda" value="{{ old('email') }}">
                                    @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user" name="password" id="password"
                                        placeholder="Masukan Password Anda">
                                    <small class="text-muted">Password minimal 8 karakter</small>
                                    @error('password')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user" name="password_confirmation"
                                        id="password_confirmation" placeholder="Konfirmasi Password Anda Kembali">
                                    <small class="text-muted">Password minimal 8 karakter</small>
                                    @error('password_confirmation')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror
                                </div>

                                <button class="btn btn-primary btn-user btn-block" type="submit">Daftar Sekarang!</button>
                            </form>
                            <div class="text-center">
                                <a class="small" href="{{route('login')}}">Sudah punya akun? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>

</body>

</html>