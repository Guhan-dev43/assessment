<!DOCTYPE html>
<html lang="en">

<head>
    <title>Resume Assessment</title>

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        input,
        textarea {
            user-select: text;
        }

        button,
        label {
            user-select: none;
        }
    </style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <header class="bg-primary text-white py-3 mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="h4 m-0">Resume Assessment Portal</h1>

            <nav>
                @auth
                    @if(auth()->user()->is_admin)
                        <a class="btn btn-light btn-sm me-2" href="{{ route('admin.dashboard') }}">Admin</a>
                    @else
                        <a class="btn btn-light btn-sm me-2" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="btn btn-light btn-sm me-2" href="{{ route('resume.upload') }}">Upload Resume</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container mb-5 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white py-3">
        <div class="container text-center">
            <p class="m-0">&copy; 2025 Your Company</p>
        </div>
    </footer>

    <script>
        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>