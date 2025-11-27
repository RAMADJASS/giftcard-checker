<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
<link rel="icon" href="{{ asset('images/tarj.png') }}" type="image/x-icon">

    <title>@yield('title', 'Tarjeta Directaa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
        }
        /* Header */
        .navbar-brand img {
            height: 50px;
            object-fit: contain;
        }
        /* Buttons */
        .btn-primary-custom {
            background-color: #0a84ff;
            color: #fff;
            font-weight: bold;
        }
        .btn-primary-custom:hover {
            background-color: #0066cc;
            color: #fff;
        }
        /* Footer */
        footer {
            background-color: #343a40;
            color: #fff;
            padding: 30px 0;
        }
        footer a {
            color: #fff;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <nav class="navbar navbar-expand-lg navbar-black bg-white">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/tarj.png') }}" alt="Tarjeta Directa">
        
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">


                <ul class="navbar-nav">
                   
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/about') }}">Acerca de</a>
                    </li>
                    <li class="nav-item">
    <a class="nav-link" href="mailto:tarjectaa@ecartes.shop">Contáctenos</a>
</li>

                </ul>
            </div>
        </div>
         
    </div>
    </nav>

    <!-- CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="mt-5">
        <div class="container text-center">
            <p>&copy; 2025 Tarjeta Directa. Todos los derechos reservados.</p>
            <p>Proudly designed by devpoint</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
