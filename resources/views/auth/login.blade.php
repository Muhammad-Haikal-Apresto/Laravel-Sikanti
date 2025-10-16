<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SIKANTI - Login</title>

  <!-- MDB CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <style>
    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Open Sans', sans-serif;
      background-color: #f4f6f9;
    }

    .full-height {
      height: 100vh;
    }

    .login-left {
      background-color: #0F6EAC;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0;
    }

    .login-left img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .login-right {
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #ffffff;
      border-top-left-radius: 40px;
      border-bottom-left-radius: 40px;
      overflow: hidden;
      box-shadow: -2px 0 8px rgba(0,0,0,0.1);
    }

    .login-form-container {
      width: 100%;
      max-width: 450px;
      padding: 2rem;
    }

    h2, h5 {
      text-align: center;
      color: #0F6EAC;
    }

    .form-label {
      font-weight: 600;
    }

    @media (max-width: 991.98px) {
      .login-left {
        display: none;
      }
      .full-height {
        height: auto;
        padding-top: 3rem;
        padding-bottom: 3rem;
      }
      .login-right {
        border-radius: 0;
        box-shadow: none;
      }
    }
  </style>
</head>
<body>

<div class="container-fluid full-height">
  <div class="row h-100">

    <!-- Kiri: Ilustrasi -->
    <div class="col-lg-6 login-left">
      <img src="{{ asset('images/sikanti.jpg') }}" alt="Ilustrasi SIKANTI">
    </div>

    <!-- Kanan: Form Login -->
    <div class="col-lg-6 login-right">
      <div class="login-form-container text-center">

        <!-- Logo Arsip -->
        <div class="mb-3">
          <img src="{{ asset('images/logo3.png') }}" alt="SIKANTI" class="img-fluid" style="max-width: 100px; height: auto;">
        </div>


        <!-- Judul -->
        <h3 class="mb-1 fw-bold" style="color: #333333;">SISTEM KELOLA ARSIP</h3>
        <h5 class="mb-4" style="color: #6c757d;">Balai Bahasa Provinsi Jambi</h5>


        <!-- Notifikasi Error -->
        @if (session('error'))
          <div class="alert alert-danger" role="alert">
            {{ session('error') }}
          </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.post') }}" method="POST" class="text-start mt-2">
          @csrf

          <!-- NIP -->
          <div class="form-outline mb-4">
            <input type="text" id="nip" name="nip" value="{{ old('nip') }}"
                   class="form-control form-control-lg @error('nip') is-invalid @enderror"
                   placeholder="Masukkan NIP" required />
            <label class="form-label text-sm text-muted" for="nip">Nomor Induk Pegawai (NIP)</label>
            @error('nip')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <!-- Password -->
          <div class="form-outline mb-4">
            <input type="password" id="password" name="password"
                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                   placeholder="Masukkan Kata Sandi" required />
            <label class="form-label text-sm text-muted" for="password">Kata Sandi</label>
            @error('password')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
          <!-- Tombol Login -->
          <button type="submit" class="btn btn-primary btn-lg w-100">
            <i class="fas fa-sign-in-alt me-2"></i>Masuk
          </button>
          <div class="d-flex justify-content-center align-items-center mt-3">
            <a href="{{ route('password.request') }}" class="text-primary text-decoration-underline small">
              Lupa Kata Sandi?
            </a>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<!-- MDB JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>




</body>
</html>
