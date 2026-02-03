<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreGradeRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateGradeRequest;
use App\Models\Activity;
use App\Models\Grade;
use App\Traits\ImportExcelTrait;

class GradeController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grades = Grade::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Grade',
            'description' => 'L\'utilisateur est sur la tables grade',
        ]);
        return view('admin.grades.index', compact('grades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Grade',
            'description' => 'L’utilisateur est sur la page de creation d\'un grade',
        ]);
        return view('admin.grades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGradeRequest $request)
    {
        $data = $request->validated();

        // Vérification facultative pour éviter les doublons
        if (Grade::where('libelleGrade', $data['libelleGrade'])->exists()) {
            return back()->withErrors(['libelle' => 'Ce libellé existe déjà.'])->withInput();
        }

        Grade::create([
            'libelleGrade' => $data['libelleGrade'],
            'nomGrade' => $data['nomGrade'],
        ]);
    Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Grade',
            'description' => 'L’utilisateur crée un nouveau grade',
        ]);
        return redirect()->route('admin.grades.index')->with('success', 'Grade créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Grade $grade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Grade $grade)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Grade',
            'description' => 'L’utilisateur est sur la page de modification d\'un grade',
        ]);
    return view('admin.grades.edit', compact('grade'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGradeRequest $request, $id)
{
    $grade = Grade::findOrFail($id);

    $grade->update([
        'libelleGrade' => $request->libelleGrade,
        'nomGrade' => $request->nomGrade,
    ]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Grade',
            'description' => 'L’utilisateur modifi le grade',
        ]);
    return redirect()->route('admin.grades.index')->with('success', 'Grade mis à jour avec succès.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Grade $grade)
    {
        $grade->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Grade',
            'description' => 'L’utilisateur supprime un grade',
        ]);
        return back()->with('error', 'Grade supprimer avec succès?');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Grades';
    }

    protected function getModelClass(): string
    {
        return Grade::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom du Grade', 'column' => 'nomG', 'example' => 'Caporal'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nomG' => 'required|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.grades.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return Grade::where('nomG', $data['nomG'])->exists();
    }
}
