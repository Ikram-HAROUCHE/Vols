<?php
namespace App\Http\Controllers;

use App\Models\CompagnieAerienne;
use App\Mail\CompagnieMail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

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

        $compagnie = CompagnieAerienne::create($validated);

        Mail::to('ikramharouche9@gmail.com')
            ->later(now()->addMinutes(5), new CompagnieMail($compagnie));

        return redirect()
            ->route('compagnies.index')
            ->with('success', 'La compagnie a été ajoutée avec succès et un email a été envoyé.');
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

    public function exportPDF()
    {
        $compagnies = CompagnieAerienne::withCount('vols')
            ->has('vols', '>', 0)
            ->orderBy('id', 'desc')
            ->get();

        $pdf = Pdf::loadView('compagnies.pdf', compact('compagnies'));

        return $pdf->download('liste_compagnies.pdf');
    }


    public function fichePDF(CompagnieAerienne $compagnie)
    {
        $compagnie->load('vols');

        $pdf = Pdf::loadView(
            'compagnies.fiche-pdf',
            compact('compagnie')
        );

        return $pdf->download(
            'fiche_compagnie_' . $compagnie->Nom . '.pdf'
        );
    }
}
    