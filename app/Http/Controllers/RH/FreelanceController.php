<?php

namespace App\Http\Controllers\RH;

use App\Http\Controllers\Controller;
use App\Models\Freelance;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FreelanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $freelances = Freelance::with('workSchedules')->paginate(10);

        return view('rh.freelances.index', compact('freelances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('rh.freelances.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:freelances,email',
            'phone' => 'nullable|string|max:20',
            'specialty' => 'required|string|max:255',
            'hourly_rate' => 'required|numeric|min:0',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'status' => 'required|in:active,inactive,under_contract,completed',
            'notes' => 'nullable|string',
        ]);

        Freelance::create($validated);

        return redirect()->route('freelances.index')
            ->with('success', 'Freelance créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Freelance $freelance): View
    {
        $freelance->load('workSchedules');

        return view('rh.freelances.show', compact('freelance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Freelance $freelance): View
    {
        return view('rh.freelances.edit', compact('freelance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Freelance $freelance): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:freelances,email,' . $freelance->id,
            'phone' => 'nullable|string|max:20',
            'specialty' => 'required|string|max:255',
            'hourly_rate' => 'required|numeric|min:0',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'status' => 'required|in:active,inactive,under_contract,completed',
            'notes' => 'nullable|string',
        ]);

        $freelance->update($validated);

        return redirect()->route('freelances.index')
            ->with('success', 'Freelance mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Freelance $freelance): RedirectResponse
    {
        $freelance->delete();

        return redirect()->route('freelances.index')
            ->with('success', 'Freelance supprimé avec succès.');
    }
}
