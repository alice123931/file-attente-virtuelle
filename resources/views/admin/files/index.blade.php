@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des Files d'Attente</h2>
    <a href="{{ route('admin.files.create') }}" class="btn btn-primary">+ Nouvelle File</a>
</div>

<div class="row">
    @forelse($files as $file)
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $file->nom }}</h5>
                <p class="text-muted">{{ $file->service }}</p>
                <p>⏱ {{ $file->temps_moyen }} min/client</p>
                <p>
                    <span class="badge bg-warning text-dark">
                        {{ $file->nbEnAttente() }} en attente
                    </span>
                </p>
                <div class="d-flex gap-2 mt-2">
                    <a href="{{ route('admin.files.edit', $file) }}" class="btn btn-sm btn-secondary">Modifier</a>
                    <form method="POST" action="{{ route('admin.files.appeler', $file) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">Appeler suivant</button>
                    </form>
                    <form method="POST" action="{{ route('admin.files.destroy', $file) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Supprimer cette file ?')">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
        <p class="text-muted">Aucune file créée pour le moment.</p>
    @endforelse
</div>

@endsection