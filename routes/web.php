<?php

use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\StagaireController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::get("/",function(){
    return "hello";
});



/*

Route::post("/claculer",function(Request $request){
$a=$request->input("a");
$b=$request->input("b");
$choix=$request->input("op");
$result="";
switch($choix){
    case'+';
    return $result=$a+$b;
    break ;
    case'-';
    return $result=$a-$b;
    break ;
    case'*';
    return $result=$a*$b;
    break ;
    case'/';
    return $b!=0 ? $result=$a/$b : $result="division par 0 imposible"  ;
    break ;
    }

    return view("result",compact("result"));
    })->name("post");


Route::get("/",function(){
    $prodacts=[
        ["title"=>"walo1","price"=>22],
        ["title"=>"walo2","price"=>43],
        ["title"=>"walo3","price"=>5],
        ];
        return view("products",compact("prodacts"));
});

*/

///Route::resource('stagaire', StagaireController::class);

Route::resource('annonces',AnnonceController::class);





