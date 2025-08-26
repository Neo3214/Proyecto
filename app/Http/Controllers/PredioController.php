<?php

namespace App\Http\Controllers;

use App\Models\Predio;
use Illuminate\Http\Request;


class PredioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $predios = Predio::latest()->paginate(5);
        return view('predios.index', compact('predios'));
    

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('predios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'clave_catastral' => 'required|unique:predios,clave_catastral',
            'propietario' => 'required',
            'direccion' => 'required',
            'superficie' => 'required',
            ]);

        Predio::create($request->all());

        return redirect()->route('predios.index')->with('success', 'Predio creado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Predio $predio)
    {
         return view('predios.show', compact('predio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Predio $predio)
    {
        return view('predios.edit', compact('predio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Predio $predio)
    {
         $request->validate([
            'clave_catastral' => 'required|unique:predios,clave_catastral,' . $predio->id,
            'propietario' => 'required',
            'direccion' => 'required',
            'superficie' => 'required',
        ]);

        $predio->update($request->all());

        return redirect()->route('predios.index')->with('success', 'Predio actualizado con éxito.');
   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Predio $predio)
    {
        $predio->delete();

        return redirect()->route('predios.index')->with('success', 'Predio eliminado con éxito.');

    }
}
