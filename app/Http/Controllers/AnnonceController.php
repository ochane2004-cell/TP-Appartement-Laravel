<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = Annonce::all();
        return view('annones.index', compact('annonces'));
    }

    public function create()
    {
        return view('annones.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'type' => 'required',
            'ville' => 'required',
            'superficie' => 'required|integer',
            'prix' => 'required|numeric',
            'photo' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $data['neuf'] = $request->has('neuf');

        Annonce::create($data);

        return redirect()->route('annonces.index')
            ->with('success', 'Annonce créée avec succès');
    }

    public function show(Annonce $annonce)
    {
        return view('annones.show', compact('annonce'));
    }

    public function edit(Annonce $annonce)
    {
        return view('annones.edit', compact('annonce'));
    }

    public function update(Request $request, Annonce $annonce)
    {
        $data = $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'type' => 'required',
            'ville' => 'required',
            'superficie' => 'required|integer',
            'prix' => 'required|numeric',
            'photo' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $data['neuf'] = $request->has('neuf');

        $annonce->update($data);

        return redirect()->route('annonces.index')
            ->with('success', 'Annonce modifiée avec succès');
    }

    public function destroy(Annonce $annonce)
    {
        $annonce->delete();

        return redirect()->route('annonces.index')
            ->with('success', 'Annonce supprimée avec succès');
    }
}
