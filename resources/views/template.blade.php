<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light" style="width: 95%">

    @if(session('is_login'))
    <nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4 shadow-sm">
        <div class="container-fluid px-5">
            <span class="navbar-brand mb-0 h1">
                 😆🩵Halloww, {{ session('username') }} 
                
            </span>
            
            <a href="{{ route('logout') }}" class="btn btn-danger btn-sm fw-bold">Logout</a>
        </div>
    </nav>
    @endif

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>