
@extends('layouts.app')

@section('title', 'Liste des vols')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1 fw-bold text-white">Liste des Vols</h2>
            <p class="mb-0 small text-secondary">
                Total : <strong class="text-light">{{ $vols->count() }}</strong> vol(s)
            </p>
        </div>
        <a href="{{ route('vols.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-circle me-1"></i>Nouveau vol
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-4">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <div class="card card-glass">
        <div class="card-body p-0">
            @if ($vols->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Numéro Vol</th>
                                <th>Destination</th>
                                <th>Compagnie Aérienne</th>
                                <th class="pe-4 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($vols as $vol)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $vol->id }}</td>

                                    <td>
                                        <span class="badge badge-soft">
                                            {{ $vol->NumeroVol }}
                                        </span>
                                    </td>

                                    <td class="fw-semibold text-white">
                                        {{ $vol->Destination }}
                                    </td>

                                    <td>
                                        {{ $vol->compagnie->Nom ?? '—' }}
                                    </td>

                                    <td class="pe-4 text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            {{-- Bouton Modifier --}}
                                            <a href="{{ route('vols.edit', $vol->id) }}"
                                               class="btn btn-warning btn-sm"
                                               title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- Bouton Supprimer --}}
                                            <form action="{{ route('vols.destroy', $vol->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce vol ?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 px-3">
                    <i class="bi bi-airplane fs-1 d-block mb-2 text-secondary"></i>
                    <p class="mb-3">Aucun vol enregistré pour le moment.</p>
                    <a href="{{ route('vols.create') }}" class="btn btn-accent btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Ajouter le premier vol
                    </a>
                </div>
            @endif
        </div>
        <a href="{{ route('vols.pdf') }}"
           class="btn btn-danger"
           target="_blank">
            <i class="fas fa-file-pdf"></i>
            Exporter PDF
        </a>
    </div>
@endsection
