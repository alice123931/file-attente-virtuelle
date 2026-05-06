@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard Admin — QueueEase</h2>
<p class="text-muted">Gérez vos files d'attente en temps réel</p>
    <a href="{{ route('admin.files.create') }}" class="btn btn-primary">+ Nouvelle File</a>
</div>

@forelse($files as $file)
<div class="card mb-3 shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $file->nom }} — {{ $file->service }}</h5>
        <div class="d-flex gap-2">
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
    <div class="card-body">
        @forelse($file->tickets as $ticket)
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
            <div>
                <strong>#{{ $ticket->numero_position }}</strong>
                — {{ $ticket->user->name ?? 'Client' }}
            </div>
            <div class="d-flex gap-2 align-items-center">
                @if($ticket->statut === 'en_attente')
                    <span class="badge bg-warning text-dark">En attente</span>
                @elseif($ticket->statut === 'appele')
                    <span class="badge bg-primary">Appelé</span>
                    <form method="POST" action="{{ route('admin.tickets.servi', $ticket) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success">Marquer servi</button>
                    </form>
                @elseif($ticket->statut === 'servi')
                    <span class="badge bg-success">Servi</span>
                @endif
            </div>
        </div>
        @empty
            <p class="text-muted mb-0">Aucun client en attente.</p>
        @endforelse
    </div>
</div>
@empty
    <div class="alert alert-info">
        Aucune file créée. <a href="{{ route('admin.files.create') }}">Créer une file</a>
    </div>
@endforelse

@endsection