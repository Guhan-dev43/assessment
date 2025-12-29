<!DOCTYPE html>
<html>

<head>
    <title>Resume Assessment</title>
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        -webkit-user-select: none; /* Chrome, Safari */
        -moz-user-select: none;    /* Firefox */
        -ms-user-select: none;     /* IE/Edge */
        user-select: none;         /* Standard */
    }

    /* Allow selection inside inputs (important!) */
    input, textarea, button, label {
        user-select: none;
    }
</style>
</head>

<body class="bg-light">

    <header class="bg-primary text-white py-3 mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="h4 m-0">Resume Assessment Portal</h1>
            <nav>
                <a class="btn btn-light btn-sm me-2" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="btn btn-light btn-sm me-2" href="{{ route('resume.upload') }}">Upload Resume</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>


            </nav>
        </div>
    </header>

    <main class="container mb-5">
        @yield('content')
    </main>

    <footer class="bg-dark text-white py-3 mt-auto">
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