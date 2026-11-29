<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Parking Master')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/parking.css') }}" />
</head>
<body>

  @yield('content')
  {{ $slot ?? '' }}

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('js/parking.js') }}"></script>

  <!-- Alertas automáticas desde el Controlador de Laravel -->
  @if(session('success'))
    <script>
      Swal.fire({
        icon: 'success',
        title: '¡Operación exitosa!',
        text: "{{ session('success') }}",
        timer: 2200,
        showConfirmButton: false
      });
    </script>
  @endif

  @if(session('error'))
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Atención',
        text: "{{ session('error') }}",
        confirmButtonColor: '#3b82f6'
      });
    </script>
  @endif

  @if($errors->any())
    <script>
      Swal.fire({
        icon: 'warning',
        title: 'Verifica los datos',
        text: "{{ $errors->first() }}",
        confirmButtonColor: '#3b82f6'
      });
    </script>
  @endif
</body>
</html>