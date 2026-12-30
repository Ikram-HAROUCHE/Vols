
@extends('layouts.app')

@section('title', 'Liste des compagnies aériennes')

@section('content')

    {{-- En-tête --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h2 class="mb-1 fw-bold text-white">
                Compagnies Aériennes
            </h2>

            <p class="mb-0 small text-secondary">
                Total :
                <strong class="text-light">
                    {{ $compagnies->count() }}
                </strong>
                compagnie(s)
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            {{-- Exporter toutes les compagnies en PDF --}}
            <a href="{{ route('compagnies.pdf') }}"
               class="btn btn-danger"
               target="_blank">
                <i class="bi bi-file-pdf me-1"></i>
                Exporter PDF
            </a>

            {{-- Nouvelle compagnie --}}
            <a href="{{ route('compagnies.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-circle me-1"></i>
                Nouvelle compagnie
            </a>

        </div>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-4">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- Tableau des compagnies --}}
    <div class="card card-glass">

        <div class="card-body p-0">

            @if ($compagnies->count() > 0)

                <div class="table-responsive">

                    <table class="table table-custom table-striped table-hover align-middle mb-0">

                        <thead>
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Nombre de Vols</th>
                                <th class="pe-4 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($compagnies as $compagnie)

                                <tr>

                                    <td class="ps-4 fw-semibold">
                                        {{ $compagnie->id }}
                                    </td>

                                    <td class="fw-semibold text-white">
                                        {{ $compagnie->Nom }}
                                    </td>

                                    <td>
                                        {{ $compagnie->description ?? '—' }}
                                    </td>

                                    <td>
                                        <span class="badge badge-soft">
                                            {{ $compagnie->vols_count }} vol(s)
                                        </span>
                                    </td>

                                    <td class="pe-4 text-center">

                                        <div class="d-flex justify-content-center gap-2">

                                            {{-- Fiche PDF individuelle --}}
                                            <a href="{{ route('compagnies.fiche-pdf', $compagnie->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="Voir la fiche PDF"
                                               target="_blank">
                                                <i class="bi bi-file-pdf"></i>
                                            </a>

                                            {{-- Modifier --}}
                                            <a href="{{ route('compagnies.edit', $compagnie->id) }}"
                                               class="btn btn-warning btn-sm"
                                               title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- Supprimer --}}
                                            <form action="{{ route('compagnies.destroy', $compagnie->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette compagnie ?')">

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

                    <i class="bi bi-building fs-1 d-block mb-2 text-secondary"></i>

                    <p class="mb-3">
                        Aucune compagnie aérienne enregistrée.
                    </p>

                    <a href="{{ route('compagnies.create') }}" class="btn btn-accent btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>
                        Ajouter la première compagnie
                    </a>

                </div>

            @endif

        </div>

    </div>

@endsection
