<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Http\Requests\StoreEtudiantRequest;
use App\Http\Requests\UpdateEtudiantRequest;


class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // avec la faculté
        return response()->json(
            Etudiant::with('faculte')->get()
        );
    }
    public function inscription(StoreEtudiantRequest $request)
    {
        $etudiant = Etudiant::create($request->validated());

        // Charger la faculté associée
        $etudiant->load('faculte');

        return response()->json([
            'message' => 'Inscription réussie',
            'data' => $etudiant
        ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEtudiantRequest $request)
    {
        $etudiant = Etudiant::create($request->validated());

        // charger la faculté
        $etudiant->load('faculte');

        return response()->json([
            'message' => 'Etudiant créé avec succès',
            'data' => $etudiant
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Etudiant $etudiant)
    {
        return response()->json(
            $etudiant->load('faculte')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEtudiantRequest $request, Etudiant $etudiant)
    {
        $etudiant->update($request->validated());

        return response()->json([
            'message' => 'Etudiant mis à jour avec succès',
            'data' => $etudiant
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();

        return response()->json([
            'message' => 'Etudiant supprimé avec succès'
        ]);
    }
}