@extends('layouts.master')
@section('content')
<h1>List un Stagaire</h1>
 <a class="btn btn-primary" href="">Ajouter un Stagaire</a>
<div>
    <table class="table table-hover">
        <thead class="table table-dark">
            <th>Nom</th>
            <th>Note</th>
            <th>Action</th>
        </thead>
        <tbody>

                @foreach ($stagaires as $stagaire)
                <tr>
                    <td>{{$stagaire->nom}}</td>
                    <td>{{$stagaire->genre}}</td>
                    <td>{{$stagaire->note}}</td>
                    <td>
                        <button>Voir</button></td>
                        <button>Editer</button> </td>
                        <button>Supprimer</button></td>
                </tr>

                @endforeach
         

        </tbody>
    </table>
</div>

@endsection
