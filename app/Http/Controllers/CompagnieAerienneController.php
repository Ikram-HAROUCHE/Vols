<?php
namespace App\Http\Controllers;

use App\Models\CompagnieAerienne;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompagnieAerienneController extends Controller
{
    public function index()
    {
        $compagnies = CompagnieAerienne::withCount('vols')
            ->orderBy('id', 'desc')
            ->get();

        return view('compagnies.index', compact('compagnies'));
    }

    public function create()
    {
        return view('compagnies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Nom' => ['required', 'string', 'max:100', 'unique:compagnie_aeriennes,Nom'],
            'description' => ['nullable', 'string'],
        ]);

        CompagnieAerienne::create($validated);

        return redirect()
            ->route('compagnies.index')
            ->with('success', 'La compagnie aérienne a été ajoutée avec succès.');
    }

    public function edit(CompagnieAerienne $compagnie)
    {
        return view('compagnies.edit', compact('compagnie'));
    }

    public function update(Request $request, CompagnieAerienne $compagnie)
    {
        $validated = $request->validate([
            'Nom' => [
                'required',
                'string',
                'max:100',
                Rule::unique('compagnie_aeriennes', 'Nom')->ignore($compagnie->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $compagnie->update($validated);

        return redirect()
            ->route('compagnies.index')
            ->with('success', 'La compagnie aérienne a été modifiée avec succès.');
    }

    public function destroy(CompagnieAerienne $compagnie)
    {
    $compagnie->vols()->delete();

    $compagnie->delete();

    return redirect()
        ->route('compagnies.index')
        ->with('success', 'La compagnie et ses vols associés ont été supprimés avec succès.');
   }
}
