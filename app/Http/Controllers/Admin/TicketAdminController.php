<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FileAttente;
use App\Models\Ticket;

class TicketAdminController extends Controller
{
    public function index()
    {
        $files = FileAttente::with(['tickets' => function($q) {
            $q->where('statut', 'en_attente')->orderBy('numero_position');
        }])->get();

        return view('admin.tickets.index', compact('files'));
    }

    public function appelerSuivant(FileAttente $file)
    {
        $ticket = Ticket::where('file_attente_id', $file->id)
            ->where('statut', 'en_attente')
            ->orderBy('numero_position')
            ->first();

        if (!$ticket) {
            return back()->with('info', 'File vide, personne à appeler.');
        }

        $ticket->update(['statut' => 'appele']);

        return back()->with('success', 'Client #' . $ticket->numero_position . ' appelé !');
    }

    public function marquerServi(Ticket $ticket)
    {
        $ticket->update(['statut' => 'servi']);
        return back()->with('success', 'Client marqué comme servi !');
    }
}