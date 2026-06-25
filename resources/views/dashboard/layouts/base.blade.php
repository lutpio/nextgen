<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <link rel="icon" type="image/x-icon" href="/img/icon.png">

    {{-- font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    {{-- font --}}

    {{-- fontawesome --}}
    <script src="https://kit.fontawesome.com/bd49e73b8b.js" crossorigin="anonymous">
    </script>
    {{-- fontawesome --}}

    {{-- sweetalert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- sweetalert --}}

    {{-- trix --}}
    <link rel="stylesheet" type="text/css"
        href="https://unpkg.com/trix@2.0.0/dist/trix.css">
    <script type="text/javascript"
        src="https://unpkg.com/trix@2.0.0/dist/trix.umd.min.js"></script>
    {{-- trix --}}



    <link rel="stylesheet" href="/css/style.css">

    {{-- jquery --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js">
    </script>
    {{-- jquery --}}

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous">


    {{-- datatables --}}
    <link href="https://cdn.datatables.net/v/bs5/dt-1.13.8/datatables.min.css"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
    <link rel="stylesheet"
        href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">


    <script src="https://cdn.datatables.net/v/bs5/dt-1.13.8/datatables.min.js">
    </script>

    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js">
    </script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js">
    </script>
    <script
        src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js">
    </script>
    <script
        src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js">
    </script>
    {{-- datatabless --}}

    {{-- leafalet --}}
    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
    {{-- leafalet --}}

    <style>
        #map {
            height: 180px;
        }
    </style>
</head>

<body class="bg-body-tertiary">
    @if (session()->has('error'))
        <script>
            Swal.fire({
                title: "{{ session('error') }}",
                text: "{{ session('info') }}",
                icon: 'error',
            })
        </script>
    @elseif(session()->has('success'))
        <script>
            Swal.fire({
                title: "{{ session('success') }}",
                text: "{{ session('info') }}",
                icon: 'success',
                showConfirmButton: false,
                timer: 2000
            })
        </script>
    @endif

    @include('dashboard.layouts.partials.navbar')

    <main id="mainTag">

        <div class="d-flex pb-3">
            @include('dashboard.layouts.partials.sidebar')
            <div class="d-none d-md-block" style="margin-left:290px">
            </div>
            <div class="container mt-4 pb-5">
                @yield('main')
            </div>
        </div>
    </main>



    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <script>
        function logout() {
            Swal.fire({
                title: 'Yakin Ingin Logout?',
                icon: 'warning',
                showDenyButton: true,
                confirmButtonColor: "#198754",
                denyButtonColor: "#adb5bd",
                confirmButtonText: 'Ya',
                denyButtonText: `Tidak`,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("logout").submit();
                }
            })
        };
    </script>

</body>

</html>
