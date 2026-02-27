@extends('layouts.master')
@section('content')
<ul>
    @foreach ($prodacts as $prodact )
    <x-prodacts-cards :title="$prodact['title']" :price="$prodact['price']" />
    @endforeach
</ul>
@endsection
