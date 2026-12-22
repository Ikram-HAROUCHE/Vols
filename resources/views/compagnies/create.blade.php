@extends('layouts.app')

@section('title', 'Ajouter une compagnie aérienne')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-glass">
                <div class="card-header card-header-custom d-flex align-items-center gap-2">
                    <i class="bi bi-building-add fs-5"></i>
                    <h4 class="mb-0 fs-5">Ajouter une Compagnie Aérienne</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('compagnies.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="Nom" class="form-label">Nom de la compagnie</label>
                            <input
                                type="text"
                                id="Nom"
                                name="Nom"
                                value="{{ old('Nom') }}"
                                placeholder="Ex: Royal Air Maroc"
                                class="form-control @error('Nom') is-invalid @enderror"
                            >
                            @error('Nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Description</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="Description de la compagnie aérienne..."
                                class="form-control @error('description') is-invalid @enderror"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('compagnies.index') }}" class="btn btn-outline-rose">Annuler</a>
                            <button type="submit" class="btn btn-accent">
                                <i class="bi bi-check2-circle me-1"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
