@extends('layouts.app')
@section('title', 'Accueil')
@section('content')

<div class="text-center py-5">
    <h1 class="display-4 fw-bold">🎫 QueueEase</h1>
    <p class="lead text-muted mt-2">
        "Votre place, sans l'attente"
    </p>

    <div class="row justify-content-center mt-5">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div style="font-size: 40px;">⏱️</div>
                    <h5 class="mt-2">Gagnez du temps</h5>
                    <p class="text-muted">Réservez votre place en ligne sans vous déplacer</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div style="font-size: 40px;">📱</div>
                    <h5 class="mt-2">Suivez en temps réel</h5>
                    <p class="text-muted">Consultez votre position dans la file à tout moment</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div style="font-size: 40px;">✅</div>
                    <h5 class="mt-2">Simple et rapide</h5>
                    <p class="text-muted">Interface intuitive pour clients et administrateurs</p>
                </div>
            </div>
        </div>
    </div>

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