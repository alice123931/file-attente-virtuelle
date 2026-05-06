@extends('layouts.app')
@section('title', 'Modifier la File')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-4">Modifier la File : {{ $file->nom }}</h4>

                <form method="POST" action="{{ route('admin.files.update', $file) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nom de la file *</label>
                        <input type="text" name="nom" class="form-control"
                               value="{{ old('nom', $file->nom) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service *</label>
                        <input type="text" name="service" class="form-control"
                               value="{{ old('service', $file->service) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Temps moyen (minutes) *</label>
                        <input type="number" name="temps_moyen" class="form-control"
                               value="{{ old('temps_moyen', $file->temps_moyen) }}" min="1" max="60">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('admin.files.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection