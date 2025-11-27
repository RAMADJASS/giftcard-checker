@extends('layouts.app')

@section('title', 'Acerca de Tarjeta Directa')

@section('content')

<div class="container py-5">

    
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5 text-primary">Acerca de Tarjeta Directa</h1>
        <p class="text-muted fs-5 mx-auto" style="max-width:700px;">
            En un entorno digital donde las tarjetas regalo se han convertido en una herramienta esencial para regalar, comprar o realizar pagos en línea, a menudo resulta difícil distinguir las plataformas seguras de las fraudulentas.
        </p>
    </div>

    
    <div class="bg-white p-5 rounded shadow-sm mb-5">
        <p class="fs-5">
            A partir de esta necesidad nació <strong>Tarjeta Directa</strong>, una plataforma independiente y segura dedicada a la verificación de la validez y autenticidad de las tarjetas regalo antes de su uso.
        </p>
        <p class="fs-5">
            Conscientes de los inconvenientes —e incluso de las pérdidas económicas— que pueden causar las tarjetas inválidas o falsificadas, hemos diseñado una herramienta sencilla, rápida y precisa, accesible para todos. Nuestro objetivo es permitir que cada usuario verifique sus tarjetas con total confianza.
        </p>
    </div>

    
    <div class="bg-light p-5 rounded shadow-sm mb-5">
        <h3 class="fw-bold text-primary mb-4">Tarjetas más populares verificables</h3>
        <ul class="list-group list-group-flush fs-5">
            <li class="list-group-item"><span class="me-2">🎮</span><strong>Steam:</strong> para los amantes de los videojuegos</li>
            <li class="list-group-item"><span class="me-2">💳</span><strong>Transcash:</strong> pagos rápidos y sin cuenta bancaria</li>
            <li class="list-group-item"><span class="me-2">💰</span><strong>Paysafecard:</strong> compras en línea completamente seguras</li>
            <li class="list-group-item"><span class="me-2">🍏</span><strong>App Store & iTunes:</strong> para disfrutar al máximo del universo Apple</li>
        </ul>
    </div>

    
    <div class="bg-white p-5 rounded shadow-sm mb-5">
        <h3 class="fw-bold text-primary mb-4">Nuestra misión</h3>
        <p class="fs-5">
            Proteger a los consumidores contra el fraude y las estafas, garantizando un servicio fiable, transparente y constantemente actualizado. Creemos firmemente que cada usuario merece herramientas digitales claras, seguras y honestas, a la altura de la confianza que deposita en nosotros.
        </p>
        <p class="fs-5">
            Gracias a una interfaz intuitiva y a sistemas de verificación automatizados, Tarjeta Directa le permite ahorrar tiempo, evitar sorpresas desagradables y realizar sus compras con total tranquilidad. Su seguridad es nuestra prioridad, y trabajamos cada día para que la confianza sea el pilar fundamental de su experiencia en nuestra plataforma.
        </p>
    </div>

    
    <div class="text-center mb-5">
        <img src="{{ asset('images/tarjeta-about.jpg') }}" alt="Seguridad y Confianza" class="img-fluid rounded shadow-sm" style="max-width:600px;">
    </div>

</div>

@endsection
