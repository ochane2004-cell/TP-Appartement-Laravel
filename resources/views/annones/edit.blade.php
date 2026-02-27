@extends('layouts.master')

@section('content')

<form method="POST" enctype="multipart/form-data"
      action="{{ isset($annonce) ? route('annonces.update',$annonce) : route('annonces.store') }}">
    @csrf
    @if(isset($annonce))
        @method('PUT')
    @endif

    <input type="text" name="titre" placeholder="Titre"
        value="{{ $annonce->titre ?? '' }}" class="form-control mb-2">

    <textarea name="description" class="form-control mb-2"
        placeholder="Description">{{ $annonce->description ?? '' }}</textarea>

    <select name="type" class="form-control mb-2">
        <option>Appartement</option>
        <option>Maison</option>
        <option>Villa</option>
        <option>Magasin</option>
        <option>Terrain</option>
    </select>

    <input type="text" name="ville" placeholder="Ville"
        value="{{ $annonce->ville ?? '' }}" class="form-control mb-2">

    <input type="number" name="superficie" placeholder="Superficie"
        value="{{ $annonce->superficie ?? '' }}" class="form-control mb-2">

    <input type="number" step="0.01" name="prix" placeholder="Prix"
        value="{{ $annonce->prix ?? '' }}" class="form-control mb-2">

    <div class="form-check mb-2">
        <input type="checkbox" name="neuf" class="form-check-input"
            {{ isset($annonce) && $annonce->neuf ? 'checked' : '' }}>
        <label class="form-check-label">Neuf</label>
    </div>

    <input type="file" name="photo" class="form-control mb-2">

    <button class="btn btn-success">Enregistrer</button>
</form>

@endsection
