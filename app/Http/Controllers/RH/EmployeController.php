<?php

namespace App\Http\Controllers\RH;

use App\Http\Controllers\Controller;
use App\Models\Employe;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmployeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $employes = Employe::with('departement')->paginate(10);

        return view('rh.employes.index', compact('employes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $departements = Departement::all();

        return view('rh.employes.create', compact('departements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employes,email',
            'phone' => 'nullable|string|max:20',
            'departement_id' => 'required|exists:departements,id',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'required|date',
            'status' => 'required|in:active,inactive,terminated',
            'notes' => 'nullable|string',
        ]);

        Employe::create($validated);

        return redirect()->route('employes.index')
            ->with('success', 'Employé créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employe $employe): View
    {
        $employe->load(['departement', 'leaveRequests', 'workSchedules']);

        return view('rh.employes.show', compact('employe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employe $employe): View
    {
        $departements = Departement::all();

        return view('rh.employes.edit', compact('employe', 'departements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employe $employe): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employes,email,' . $employe->id,
            'phone' => 'nullable|string|max:20',
            'departement_id' => 'required|exists:departements,id',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'required|date',
            'status' => 'required|in:active,inactive,terminated',
            'notes' => 'nullable|string',
        ]);

        $employe->update($validated);

        return redirect()->route('employes.index')
            ->with('success', 'Employé mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employe $employe): RedirectResponse
    {
        $employe->delete();

        return redirect()->route('employes.index')
            ->with('success', 'Employé supprimé avec succès.');
    }
}
