@extends('layouts.app')
@section('title', 'Accueil')
@section('content')

<div class="text-center py-5">
    <h1 class="display-4 fw-bold">🎫 File d'Attente Virtuelle</h1>
    <p class="lead text-muted mt-3">
        Réservez votre place en ligne et évitez l'attente physique !
    </p>

    @guest
        <div class="mt-4 d-flex gap-3 justify-content-center">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Se connecter</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">S'inscrire</a>
        </div>
    @endguest

    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-lg mt-4">
                Dashboard Admin
            </a>
        @else
            <a href="{{ route('client.files.index') }}" class="btn btn-primary btn-lg mt-4">
                Voir les files disponibles
            </a>
        @endif
    @endauth
</div>

@endsection