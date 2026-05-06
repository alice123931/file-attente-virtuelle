<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FileAttente;
use Illuminate\Http\Request;

class FileAttenteController extends Controller
{
    public function index()
    {
        $files = FileAttente::all();
        return view('admin.files.index', compact('files'));
    }

    public function create()
    {
        return view('admin.files.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:100',
            'service'     => 'required|string|max:100',
            'temps_moyen' => 'required|integer|min:1|max:60',
        ]);

        FileAttente::create($request->all());

        return redirect()->route('admin.files.index')
                         ->with('success', 'File créée avec succès !');
    }

    public function edit(FileAttente $file)
    {
        return view('admin.files.edit', compact('file'));
    }

    public function update(Request $request, FileAttente $file)
    {
        $request->validate([
            'nom'         => 'required|string|max:100',
            'service'     => 'required|string|max:100',
            'temps_moyen' => 'required|integer|min:1|max:60',
        ]);

        $file->update($request->all());

        return redirect()->route('admin.files.index')
                         ->with('success', 'File modifiée avec succès !');
    }

    public function destroy(FileAttente $file)
    {
        $file->delete();
        return redirect()->route('admin.files.index')
                         ->with('success', 'File supprimée !');
    }
}
