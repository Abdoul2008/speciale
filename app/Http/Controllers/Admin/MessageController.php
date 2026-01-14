<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Message;
use App\Models\User;
use App\Http\Requests\StoreMessageRequest;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $messagesRecus = auth()->user()
            ->messagesRecus()
            ->with('expediteur')
            ->latest()
            ->paginate(10, ['*'], 'recus_page'); // Pour pagination indépendante

        $messagesEnvoyes = auth()->user()
            ->messagesEnvoyes()
            ->with('destinataire')
            ->latest()
            ->paginate(10, ['*'], 'envoyes_page'); // Pagination indépendante

            Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Messages',
            'description' => 'L\'utilisateur est sur la liste des Messages',
        ]);
        return view('admin.messages.index', compact('messagesRecus', 'messagesEnvoyes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        
        $users = User::where('id', '!=', auth()->id())->get();
        
        $replyTo = null;
        if ($request->has('reply_to')) {
            $replyTo = Message::findOrFail($request->reply_to);
            $this->authorize('view', $replyTo);
        }
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Messages',
            'description' => 'L\'utilisateur est sur la page d\'envoyer d\'un Messages',
        ]);
        return view('admin.messages.create', compact('users', 'replyTo'));
    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(StoreMessageRequest $request)
        {
            $data = $request->validated();
            
            // Gestion de la pièce jointe
            $attachmentPath = null;
            $attachmentName = null;
            
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $attachmentName = $file->getClientOriginalName();
                $attachmentPath = $file->storeAs('attachments', $attachmentName, 'public');
                // $attachmentPath = $file->store('attachments', 'public');
            }
            
            // Envoi à chaque destinataire
            foreach ($request->destinataire_id as $destinataireId) {
                Message::create([
                    'expediteur_id' => auth()->id(),
                    'destinataire_id' => $destinataireId,
                    'sujet' => $data['sujet'],
                    'contenu' => $data['contenu'],
                    'attachment_path' => $attachmentPath,
                    'attachment_name' => $attachmentName,
                ]);
            }
            Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Messages',
            'description' => 'L\'utilisateur à envoyer un Messages',
            ]);
            return redirect()->route('messages.index')
                ->with('success', 'Message(s) envoyé(s) avec succès!');
        }

    /**
     * Display the specified resource.
     */
        public function show(Message $message)
        {
            $this->authorize('view', $message);

            // Marquer comme lu uniquement si c'est la première lecture (lu_at = null)
            if ($message->destinataire_id === auth()->id() && is_null($message->lu_at)) {
                $message->lu_at = now();
                $message->save();
            }
            Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Messages',
            'description' => 'L\'utilisateur à lu le Message',
        ]);
            return view('admin.messages.show', compact('message'));
        }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
