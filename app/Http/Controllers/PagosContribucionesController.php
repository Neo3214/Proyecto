<?php

namespace App\Http\Controllers;

use App\Models\pagos_contribuciones;
use Illuminate\Http\Request;

class PagosContribucionesController extends Controller
{
    // Mostrar todos los pagos
    public function index()
    {
        $pagos = pagos_contribuciones::all();
        return view('Pagos_contribuciones.index', compact('pagos'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('Pagos_contribuciones.create');
    }

    // Guardar nuevo pago
    public function store(Request $request)
    {
        $request->validate([
            'clave_catastral' => 'required',
            'concepto' => 'required',
            'monto' => 'required|numeric',
            'fecha_pago' => 'required|date',
            'metodo_pago' => 'required',
            'estatus' => 'required',
        ]);
        pagos_contribuciones::create($request->all());
        return redirect()->route('pagos_contribuciones.index')->with('success', 'Pago creado correctamente');
    }

    // Mostrar un pago específico
    public function show($id)
    {
        $pago = pagos_contribuciones::findOrFail($id);
        return view('Pagos_contribuciones.show', compact('pago'));
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $pago = pagos_contribuciones::findOrFail($id);
        return view('Pagos_contribuciones.edit', compact('pago'));
    }

    // Actualizar pago
    public function update(Request $request, $id)
    {
        $request->validate([
            'clave_catastral' => 'required',
            'concepto' => 'required',
            'monto' => 'required|numeric',
            'fecha_pago' => 'required|date',
            'metodo_pago' => 'required',
            'estatus' => 'required',
        ]);
        $pago = pagos_contribuciones::findOrFail($id);
        $pago->update($request->all());
        return redirect()->route('pagos_contribuciones.index')->with('success', 'Pago actualizado correctamente');
    }

    // Eliminar pago
    public function destroy($id)
    {
        $pago = pagos_contribuciones::findOrFail($id);
        $pago->delete();
        return redirect()->route('pagos_contribuciones.index')->with('success', 'Pago eliminado correctamente');
    }
}
