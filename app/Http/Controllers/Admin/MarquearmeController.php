<?php

namespace App\Http\Controllers\Admin;

use App\Models\Marquearme;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMarquearmeRequest;
use App\Http\Requests\UpdateMarquearmeRequest;
use App\Traits\ImportExcelTrait;

class MarquearmeController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $marquearmes=Marquearme::all();
       return view('admin.marquearmes.index',compact('marquearmes')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.marquearmes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMarquearmeRequest $request)
   {
        $data = $request->validated();

        // Vérification facultative pour éviter les doublons
        if (Marquearme::where('nomMarquearme', $data['nomMarquearme'])->exists()) {
            return back()->withErrors(['nomMarquearme' => 'Cette marque existe déjà.'])->withInput();
        }

        Marquearme::create([
            'nomMarquearme' => $data['nomMarquearme'],
            'obsMarquearme' => $data['obsMarquearme'],
        ]);

        return redirect()->route('admin.marquearmes.index')->with('success', 'Marque créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Marquearme $marquearme)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marquearme $marquearme)
    {
        return view('admin.marquearmes.edit',compact('marquearme'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMarquearmeRequest $request,$id)
    {
         $marquearme = Marquearme::findOrFail($id);

    $marquearme->update([
        'nomMarquearme' => $request->nomMarquearme,
        'obsMarquearme' => $request->obsMarquearme,

    ]);

    return redirect()->route('admin.marquearmes.index')->with('success', 'Marque arme mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marquearme $marquearme)
    {
        $marquearme->delete();
        return back()->with('error','Marque supprimer avec succès');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Marques d\'Armes';
    }

    protected function getModelClass(): string
    {
        return Marquearme::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom de la Marque', 'column' => 'nomMarquearme', 'example' => 'Glock'],
            ['label' => 'Observation', 'column' => 'obsMarquearme', 'example' => 'Fabricant autrichien'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nomMarquearme' => 'required|string|max:255',
            'obsMarquearme' => 'nullable|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.marquearmes.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return Marquearme::where('nomMarquearme', $data['nomMarquearme'])->exists();
    }
}
