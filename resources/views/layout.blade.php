<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Pemancingan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        
        body {
            background: #f5f7f9;
        }
        .navbar {
            background-color: #198754;
        }
        .card {
            border-radius: 15px;
        }
        .btn {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold">🎣 Pemancingan</a>
        <div>
            <a href="/" class="text-white me-3">Home</a>
            <a href="/kolam" class="text-white me-3">Lokasi</a>
            <a href="/my-booking" class="text-white me-3">Booking Saya</a>

            @guest
                <a href="/login" class="text-white">Login</a>
            @endguest

            @auth
                <span class="text-white me-2">
                    {{ auth()->user()->name }}
                </span>

                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>


<div class="container mt-4">
   
    @yield('content')
</div>

</body>
</html>