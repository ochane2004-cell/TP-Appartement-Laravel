@extends('layouts.master')

@section('content')
<div class="card w-50 text-center align-items-center">
    <h2 class="card-title">{{ $annonce->titre }}</h2>
    <div class="card-body">
        <div class="card-text">
            <div class="card-image">
                @if($annonce->photo)
             <img src="{{ asset('storage/'.$annonce->photo) }}" width="200">
                @endif
            </div>
            <p>
            {{ $annonce->description }}
            </p>
            <p><strong>Type:</strong> {{ $annonce->type }}</p>
            <p><strong>Ville:</strong> {{ $annonce->ville }}</p>
            <p><strong>Superficie:</strong> {{ $annonce->superficie }} m²</p>
            <p><strong>Prix:</strong> {{ $annonce->prix }}</p>
        </div>
    </div>
</div>
@endsection
