<?php
namespace App\Http\Controllers;
use App\Models\Stagaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StagaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $stagaires=Stagaire::all();
        ///dd($stagaires);
        return view('stagaire.index',compact('stagaires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Stagaire $stagaire)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stagaire $stagaire)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stagaire $stagaire)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stagaire $stagaire)
    {
        //
    }
}
