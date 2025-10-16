<!DOCTYPE html>
<html lang="en">
  <script src="//unpkg.com/alpinejs" defer></script>

<head>
    <meta charset="UTF-8">
    <title>SIKANTI</title>

    {{-- Tailwind CSS CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    {{-- Custom CSS --}}
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery (kalau belum ada) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Moment.js -->
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>

    <!-- Daterangepicker -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col font-['Open_Sans']">

    <div class="flex h-screen overflow-hidden">
  {{-- Sidebar --}}
  @include('partials.sidebar')

  {{-- Main Content --}}
  <div class="flex-1 flex flex-col">
    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Content (scrollable) --}}
    <main class="flex-grow overflow-y-auto p-6">
      @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')
  </div>
</div>


    {{-- JS --}}
    <script src="{{ asset('js/sidebar.js') }}"></script>
    @yield('scripts')
</body>

</html>
