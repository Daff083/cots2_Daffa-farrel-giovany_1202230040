<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Manual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh">

    <div class="card shadow p-4 border-0" style="width: 400px">
        <h3 class="text-center mb-4">Login System</h3>
        
        @if(session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="fw-bold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="admin / user" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="admin123 / user123" required>
            </div>
            <button class="btn btn-primary w-100 py-2">Masuk</button>
        </form>
    </div>

</body>
</html>