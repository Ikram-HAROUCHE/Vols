<?php
namespace App\Http\Controllers;

use App\Models\CompagnieAerienne;
use App\Models\Vol;
use App\Mail\VolMail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class VolController extends Controller
{
    public function index()
    {
        $vols = Vol::with('compagnie')
            ->orderBy('id', 'desc')
            ->get();

        return view('vols.index', compact('vols'));
    }

    public function create()
    {
        $compagnies = CompagnieAerienne::orderBy('Nom')->get();

        return view('vols.create', compact('compagnies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NumeroVol' => ['required', 'string', 'max:10', 'unique:vols,NumeroVol'],
            'Destination' => ['required', 'string', 'max:100'],
            'compagnie_id' => ['required', 'exists:compagnie_aeriennes,id'],
        ]);
        $vol = Vol::create($validated);

        $vol->load('compagnie');

        Mail::to('ikramharouche9@gmail.com')
            ->later(now()->addMinutes(5), new VolMail($vol));

        return redirect()
            ->route('vols.index')
            ->with('success', 'Le vol a été ajouté avec succès et un email a été envoyé.');
    }

    public function edit(Vol $vol)
    {
        $compagnies = CompagnieAerienne::orderBy('Nom')->get();

        return view('vols.edit', compact('vol', 'compagnies'));
    }

    public function update(Request $request, Vol $vol)
    {
        $validated = $request->validate([
            'NumeroVol' => [
                'required',
                'string',
                'max:10',
                Rule::unique('vols', 'NumeroVol')->ignore($vol->id),
            ],
            'Destination' => ['required', 'string', 'max:100'],
            'compagnie_id' => ['required', 'exists:compagnie_aeriennes,id'],
        ]);

        $vol->update($validated);

        return redirect()
            ->route('vols.index')
            ->with('success', 'Le vol a été modifié avec succès.');
    }

    public function destroy(Vol $vol)
    {
        $vol->delete();

        return redirect()
            ->route('vols.index')
            ->with('success', 'Le vol a été supprimé avec succès.');
    }

    public function exportPDF()
    {
        $vols = Vol::with('compagnie')
            ->orderBy('id', 'desc')
            ->get();
    
        $pdf = Pdf::loadView('vols.pdf', compact('vols'));
    
        return $pdf->download('liste_vols.pdf');
    }
}

 