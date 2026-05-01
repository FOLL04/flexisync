<?php

namespace App\Http\Controllers\RH;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DepartementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $departements = Departement::withCount('users')->paginate(10);

        return view('rh.departements.index', compact('departements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('rh.departements.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departements,name',
        ]);

        Departement::create($request->only(['name']));

        return redirect()->route('departements.index')
            ->with('success', 'Département créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Departement $departement): View
    {
        $departement->load('users');

        return view('rh.departements.show', compact('departement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Departement $departement): View
    {
        return view('rh.departements.edit', compact('departement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Departement $departement): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departements,name,' . $departement->id,
        ]);

        $departement->update($request->only(['name']));

        return redirect()->route('departements.index')
            ->with('success', 'Département mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Departement $departement): RedirectResponse
    {
        // Vérifier si le département a des utilisateurs
        if ($departement->users()->count() > 0) {
            return redirect()->route('departements.index')
                ->with('error', 'Impossible de supprimer ce département car il contient des utilisateurs.');
        }

        $departement->delete();

        return redirect()->route('departements.index')
            ->with('success', 'Département supprimé avec succès.');
    }
}
