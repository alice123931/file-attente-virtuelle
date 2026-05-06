@extends('layouts.app')
@section('title', 'Nouvelle File')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-4">Créer une File d'Attente</h4>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.files.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nom de la file *</label>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" placeholder="ex: Caisse 1">
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service *</label>
                        <input type="text" name="service" class="form-control @error('service') is-invalid @enderror"
                               value="{{ old('service') }}" placeholder="ex: Restaurant">
                        @error('service')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Temps moyen par client (minutes) *</label>
                        <input type="number" name="temps_moyen" class="form-control"
                               value="{{ old('temps_moyen', 5) }}" min="1" max="60">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Créer</button>
                        <a href="{{ route('admin.files.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection