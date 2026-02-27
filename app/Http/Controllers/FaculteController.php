<?php

namespace App\Http\Controllers;

use App\Models\Faculte;
use App\Http\Requests\StoreFaculteRequest;
use App\Http\Requests\UpdateFaculteRequest;

class FaculteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Faculte::with('etudiants')->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFaculteRequest $request)
    {
        $faculte = Faculte::create($request->validated());

        return response()->json([
            'message' => 'Faculté créée avec succès',
            'data' => $faculte
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Faculte $faculte)
    {
        return response()->json(
            $faculte->load('etudiants')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFaculteRequest $request, Faculte $faculte)
    {
        $faculte->update($request->validated());

        return response()->json([
            'message' => 'Faculté mise à jour avec succès',
            'data' => $faculte
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faculte $faculte)
    {
        $faculte->delete();

        return response()->json([
            'message' => 'Faculté supprimée avec succès'
        ]);
    }
}