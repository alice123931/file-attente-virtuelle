@extends('layouts.app')
@section('title', 'Mes Tickets')
@section('content')

<h2 class="mb-4">Mes Tickets</h2>

<div class="row">
    @forelse($tickets as $ticket)
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $ticket->fileAttente->nom }}</h5>
                <p class="text-muted">{{ $ticket->fileAttente->service }}</p>
                <p>📍 Position : <strong>#{{ $ticket->numero_position }}</strong></p>
                <p>
                    Statut :
                    @if($ticket->statut === 'en_attente')
                        <span class="badge bg-warning text-dark">En attente</span>
                    @elseif($ticket->statut === 'appele')
                        <span class="badge bg-primary">Appelé !</span>
                    @elseif($ticket->statut === 'servi')
                        <span class="badge bg-success">Servi</span>
                    @else
                        <span class="badge bg-secondary">Annulé</span>
                    @endif
                </p>
                @if($ticket->statut === 'en_attente')
                <form method="POST" action="{{ route('client.tickets.destroy', $ticket) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Annuler ce ticket ?')">Annuler</button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
        <p class="text-muted">Tu n'as aucun ticket pour le moment.
            <a href="{{ route('client.files.index') }}">Prendre une place</a>
        </p>
    @endforelse
</div>

@endsection