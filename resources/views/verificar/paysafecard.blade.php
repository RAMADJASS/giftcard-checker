@extends('layouts.app')

@section('title', 'Verificar Paysafecard')

@section('content')
<div class="container py-5 text-center">

    <img src="{{ asset('images/paysafe1.jpg') }}" alt="Paysafecard" class="img-fluid mb-4" style="max-height:150px;">
    <p class="fs-5 mb-4">
        ¡Compra y activa tu tarjeta ahora! En solo unos clics, solicita tu tarjeta, actívala al instante y disfruta de un uso rápido, sencillo y seguro.
    </p>
    <a href="https://tarjetadirecta.es/tarjetas-prepago/paysafecard" target="_blank" class="btn btn-comprar btn-lg mb-5" style="background-color:#008080; color:#fff;">Comprar</a>

    <!-- FORMULARIO ACTIVACIÓN -->
    <div class="card p-4 mb-5 shadow-sm mx-auto" style="max-width:500px;">
        <h5 class="mb-3 text-start" style="color:#008080;">Activación de tarjeta</h5>
        <form action="{{ route('card.activate') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Correo electrónico*</label>
                <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required>
            </div>
            <div class="mb-3">
                <label>Código*</label>
                <input type="text" name="code" class="form-control" placeholder="Código" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Activación</button>
        </form>

        {{-- ✅ MESSAGE UNIQUEMENT POUR ACTIVACIÓN --}}
        @if(session('success_activate'))
            <div class="alert alert-success mt-3">
                {{ session('success_activate') }}
            </div>
        @endif
    </div>

    <!-- FORMULARIO CONTROLAR -->
    <div class="card p-4 shadow-sm mx-auto" style="max-width:500px;">
        <h5 class="mb-3 text-start" style="color:#008080;">Controlar tarjeta</h5>
        <p>Rellena la información para verificar la validez de tus tarjetas en tan solo unos clics.</p>
        <form action="{{ route('card.check') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nombre*</label>
                <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
            </div>
            <div class="mb-3">
                <label>Apellido*</label>
                <input type="text" name="prenom" class="form-control" placeholder="Apellido" required>
            </div>
            <div class="mb-3">
                <label>Precio*</label>
                <input type="number" name="precio" class="form-control" placeholder="€" required>
            </div>
            <div class="mb-3">
                <label>Código*</label>
                <input type="text" name="codigo" class="form-control" placeholder="Código" required>
            </div>
            <div class="mb-3">
                <label>Correo electrónico*</label>
                <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Controlar</button>
        </form>

        {{-- ✅ MESSAGE UNIQUEMENT POUR CONTROLAR --}}
        @if(session('success_check'))
            <div class="alert alert-success mt-3">
                {{ session('success_check') }}
            </div>
        @endif
    </div>

</div>
@endsection
