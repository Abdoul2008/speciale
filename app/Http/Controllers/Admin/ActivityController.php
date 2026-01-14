<?php

namespace App\Http\Controllers\Admin;

use App\Models\Activity;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $activities = Activity::with('user')->latest()->paginate(20); // Affichage paginé
            // Activity::create([
            //     'user_id' => auth()->id(),
            //     'action' => 'Historique des activité',
            //     'description' => 'L\'utilisateur est sur la Liste des Historiques',
            //     ]);
                return view('admin.activities.index', compact('activities'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
       //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
       //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        //
    }
}
