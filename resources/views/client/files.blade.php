@extends('layouts.app')
@section('title', 'Files disponibles')
@section('content')

<h2 class="mb-4">Files d'attente disponibles</h2>
<p class="text-muted mb-4">
    Choisissez votre file et réservez votre place en un clic !
</p>

<div class="row">
    @forelse($files as $file)
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $file->nom }}</h5>
                <p class="text-muted">{{ $file->service }}</p>
                <p>👥 <strong>{{ $file->nbEnAttente() }}</strong> personne(s) en attente</p>
                <p>⏱ ~{{ $file->nbEnAttente() * $file->temps_moyen }} min d'attente estimée</p>

                <form method="POST" action="{{ route('client.tickets.store') }}">
                    @csrf
                    <input type="hidden" name="file_attente_id" value="{{ $file->id }}">
                    <button type="submit" class="btn btn-primary w-100">
    🎫 Prendre ma place
</button>
                </form>
            </div>
        </div>
    </div>
    @empty
        <p class="text-muted">Aucune file disponible pour le moment.</p>
    @endforelse
</div>

@endsection