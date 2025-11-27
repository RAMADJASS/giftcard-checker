@extends('layouts.app')

@section('title', 'Verificador de Tarjetas Regalo')

@section('content')

<div class="container py-5">

    <!-- TITRE PRINCIPAL -->
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5 text-primary animate__animated animate__fadeInDown">Bienvenido</h1>
        <p class="text-muted fs-5 mx-auto" style="max-width:720px;">
            Verifica tus tarjetas regalo de manera rápida, segura y confiable. Selecciona la categoría que desees y accede a su verificación.
        </p>
    </div>

    <!-- IMAGES REPRESENTATIVES AVEC FOND DÉGRADÉ -->
    <div class="row justify-content-center text-center mb-5 g-4">
        <div class="col-md-4">
            <div class="overflow-hidden rounded shadow-sm hover-zoom" style="border:1px solid #eee; background: linear-gradient(135deg,#f0f4ff,#ffffff);">
                <img src="{{ asset('images/guichet2.jpg') }}" alt="Photo 1" class="img-fluid" style="height:300px; object-fit:cover; width:100%;">
            </div>
        </div>
        <div class="col-md-4">
            <div class="overflow-hidden rounded shadow-sm hover-zoom" style="border:1px solid #eee; background: linear-gradient(135deg,#f0f4ff,#ffffff);">
                <img src="{{ asset('images/guichet1.jpg') }}" alt="Photo 2" class="img-fluid" style="height:300px; object-fit:cover; width:100%;">
            </div>
        </div>
    </div>

    <!-- CARTES CLIQUABLES AVEC EFFETS -->
    <div class="row text-center g-4">

        <!-- Paysafecard -->
        <div class="col-md-3">
            <a href="{{ url('/verificar/paysafecard') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100 card-hover rounded-4 border-0">
                    <div class="p-4" style="background: linear-gradient(145deg,#00a080,#008080); border-radius: 1rem;">
                        <img src="{{ asset('images/paysafecard.png') }}" alt="Paysafecard" style="height:120px; object-fit:contain;">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Paysafecard</h5>
                        <p class="card-text text-muted small">Compras en línea seguras y sin complicaciones.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- TransCash -->
        <div class="col-md-3">
            <a href="{{ url('/verificar/transcash') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100 card-hover rounded-4 border-0">
                    <div class="p-4" style="background: linear-gradient(145deg,#ff7f50,#ff4500); border-radius: 1rem;">
                        <img src="{{ asset('images/transCash.webp') }}" alt="TransCash" style="height:120px; object-fit:contain;">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">TransCash</h5>
                        <p class="card-text text-muted small">Pagos rápidos y seguros sin necesidad de cuenta bancaria.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- App Store & iTunes -->
        <div class="col-md-3">
            <a href="{{ url('/verificar/appstore') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100 card-hover rounded-4 border-0">
                    <div class="p-4" style="background: linear-gradient(145deg,#5ac8fa,#0a84ff); border-radius: 1rem;">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg"
                             class="card-img-top" style="height:120px; object-fit:contain;">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">App Store & iTunes</h5>
                        <p class="card-text text-muted small">Verifica tus tarjetas Apple de manera rápida y segura.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Steam -->
        <div class="col-md-3">
            <a href="{{ url('/verificar/steam') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100 card-hover rounded-4 border-0">
                    <div class="p-4" style="background: linear-gradient(145deg,#00adef,#007bb5); border-radius: 1rem;">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/8/83/Steam_icon_logo.svg"
                             class="card-img-top" style="height:120px; object-fit:contain;">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Steam</h5>
                        <p class="card-text text-muted small">Verifica tus tarjetas Steam antes de canjearlas.</p>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<!-- Styles personnalisés -->
<style>
.card-hover {
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.card-hover:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 16px 32px rgba(0,0,0,0.15);
}
.hover-zoom img {
    transition: transform 0.5s ease;
}
.hover-zoom:hover img {
    transform: scale(1.08);
}
.card-body h5 {
    transition: color 0.3s;
}
.card-hover:hover .card-body h5 {
    color: #0d6efd;
}
</style>

@endsection
