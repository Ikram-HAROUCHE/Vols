
@extends('layouts.app')

@section('title', 'Modifier un vol')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-glass">

                <div class="card-header card-header-custom d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square fs-5"></i>
                    <h4 class="mb-0 fs-5">Modifier un Vol</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('vols.update', $vol->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="NumeroVol" class="form-label">Numéro du vol</label>
                            <input
                                type="text"
                                id="NumeroVol"
                                name="NumeroVol"
                                value="{{ old('NumeroVol', $vol->NumeroVol) }}"
                                placeholder="Ex: AT123"
                                class="form-control @error('NumeroVol') is-invalid @enderror"
                            >
                            @error('NumeroVol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Destination" class="form-label">Destination</label>
                            <input
                                type="text"
                                id="Destination"
                                name="Destination"
                                value="{{ old('Destination', $vol->Destination) }}"
                                placeholder="Ex: Paris"
                                class="form-control @error('Destination') is-invalid @enderror"
                            >
                            @error('Destination')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="compagnie_id" class="form-label">Compagnie Aérienne</label>
                            <select
                                id="compagnie_id"
                                name="compagnie_id"
                                class="form-select @error('compagnie_id') is-invalid @enderror"
                            >
                                <option value="">Choisir une compagnie</option>

                                @foreach ($compagnies as $compagnie)
                                    <option value="{{ $compagnie->id }}"
                                        {{ old('compagnie_id', $vol->compagnie_id) == $compagnie->id ? 'selected' : '' }}>
                                        {{ $compagnie->Nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('compagnie_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('vols.index') }}" class="btn btn-outline-rose">
                                Annuler
                            </a>

                            <button type="submit" class="btn btn-accent">
                                <i class="bi bi-check2-circle me-1"></i>Enregistrer les modifications
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
