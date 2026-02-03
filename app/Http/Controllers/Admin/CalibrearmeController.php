<?php

namespace App\Http\Controllers\Admin;

use App\Models\Calibre;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCalibreRequest;
use App\Http\Requests\UpdateCalibreRequest;
use App\Traits\ImportExcelTrait;

class CalibrearmeController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $calibrearmes=Calibre::all();
       return view('admin.calibres.index',compact('calibrearmes')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.calibres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCalibreRequest $request)
    {
        $data = $request->validated();

        // Vérification facultative pour éviter les doublons
        if (Calibre::where('nomCalibrearme', $data['nomCalibrearme'])->exists()) {
            return back()->withErrors(['nomCalibrearme' => 'Cette marque existe déjà.'])->withInput();
        }

        Calibre::create([
            'nomCalibrearme' => $data['nomCalibrearme'],
            'obsCalibrearme' => $data['obsCalibrearme'],
        ]);

        return redirect()->route('admin.calibres.index')->with('success', 'Calibre créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Calibre $calibre)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Calibre $calibrearme)
    {
         return view('admin.calibres.edit',compact('calibrearme'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCalibreRequest $request,$id)
    {
       $calibrearme = Calibre::findOrFail($id);

    $calibrearme->update([
        'nomCalibrearme' => $request->nomCalibrearme,
        'obsCalibrearme' => $request->obsCalibrearme,

    ]);

    return redirect()->route('admin.calibres.index')->with('success', 'Calibre arme mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Calibre $calibrearme)
    {
         $calibrearme->delete();
        return back()->with('error','Calibre supprimer avec succès');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Calibres d\'Armes';
    }

    protected function getModelClass(): string
    {
        return Calibre::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom du Calibre', 'column' => 'nomCalibrearme', 'example' => '9mm'],
            ['label' => 'Observation', 'column' => 'obsCalibrearme', 'example' => 'Parabellum'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nomCalibrearme' => 'required|string|max:255',
            'obsCalibrearme' => 'nullable|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.calibres.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return Calibre::where('nomCalibrearme', $data['nomCalibrearme'])->exists();
    }
}
