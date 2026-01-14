<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Service;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class ProfilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $services = Service::all();
        return view('admin.profiles.index', compact('profiles', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dernierMessageRecu = auth()->user()
        ->messagesRecus()
        ->with('expediteur')
        ->latest()
        ->first();
        $services = Service::all();
         $user = Auth::user();
        /** @var User $user */
        $recentActivities = $user->activities() // relation entre User et Activity
            ->latest()
            ->take(5)
            ->get();
        return view('admin.profiles.create', compact('services', 'recentActivities', 'dernierMessageRecu'));
    }

    /**
     * Store a newly created resource in storage.
     */


}
