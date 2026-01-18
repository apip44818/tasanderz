<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sanderz Entertainment')</title>

    {{-- Include CSS --}}
    @include('includes.frontend.style')

    {{-- Bootstrap & Icon --}}
    <link href="{{ asset('frontend/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    {{-- Tambahan CSS khusus jika ada --}}
    @stack('styles')
</head>
<body id="page-top">

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Navbar -->
            @include('includes.frontend.navbar')

            <!-- Main Content -->
            <div id="content">
                @yield('content')
            </div>

            <!-- Footer -->
            @include('includes.frontend.footer')

        </div>
    </div>

    <!-- JS Scripts -->
    <script src="{{ asset('frontend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')

</body>
</html>





{{-- <!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>@yield('title', 'Sanderz Entertainment')</title>


    <!-- Custom fonts for this template-->
    @include('includes.frontend.style')

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Topbar -->
            @include('includes.frontend.navbar')
            <!-- End of Topbar -->
            <!-- Main Content -->
            <div id="content">
                <!-- Begin Page Content -->
                @yield('content')
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            @include('includes.frontend.footer')
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

<head>
  <!-- ... -->
  <link href="{{ asset('frontend/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
</head>

<body>
  @yield('content')

  <!-- Tambahkan JS Bootstrap di bawah sebelum penutup body -->
  <script src="{{ asset('frontend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</body>

</html> --}}
