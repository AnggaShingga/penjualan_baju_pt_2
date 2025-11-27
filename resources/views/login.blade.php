<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Argon Dashboard</title>

  <!-- Argon CSS (Bootstrap 5 + custom Argon) -->

  <title>@yield('title', 'Argon Dashboard 2')</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.4/dist/sweetalert2.all.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.4/dist/sweetalert2.min.css" rel="stylesheet">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />

  <!-- Nucleo Icons -->
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- CSS Argon -->
  <link id="pagestyle" href="{{ asset('assets/css/argon-dashboard.css?v=2.0.4') }}" rel="stylesheet" />
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-header text-center bg-primary">
            <h4 class="text-white mb-0">Login</h4>
          </div>
          <div class="card-body px-5 py-4">

            <p class="text-center text-muted mb-4">Sign in to start your session</p>

            <form action="{{ route('dashboard.index') }}" method="GET">
              @csrf

              <!-- Nama -->
               <div class="mb-3">
                <label class="form-label">Nama</label>
                <div class="input-group">
                  <span class="input-group-text"></span>
                  <input type="text" name="nama" class="form-control" placeholder="Masukan Nama Anda" required>
                </span>
                </div>
              </div>

              <!-- Email -->
              <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                  <span class="input-group-text"></span>
                  <input type="email" name="email" class="form-control" placeholder="@Masukan Email Anda" required>
                </span>
                </div>
              </div>

              <!-- Password -->
              <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                  <span class="input-group-text"></span>
                  <input type="password" id="password" name="password" class="form-control" placeholder="Masukan password" required>
                  <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                    <i class="fas fa-eye"></i>
                  </span>
                </div>
              </div>

              <!-- Submit -->
              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Sign In</button>
              </div>
            </form>



          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap & Argon JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Sweet Alert -->
 <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>

@if (session('success'))
<script>
    @if (session('success'))
      Swal.fire({
        icon: "success",
        title: "Berhasil",
        text: "{{ session('success') }}",
        showConfirmButton: true
      });
    @elseif (session('error'))
      Swal.fire({
        icon: "error",
        title: "Gagal!",
        text: "{{ session('error') }}",
        showConfirmButton: true
      });
    @endif
  </script>


@endif


  <!-- Toggle Password -->
  <script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
      // Ubah type input
      const type = password.getAttribute("type") === "password" ? "text" : "password";
      password.setAttribute("type", type);

      // Ubah icon
      this.querySelector("i").classList.toggle("fa-eye");
      this.querySelector("i").classList.toggle("fa-eye-slash");
    });
  </script>

</body>
</html>
