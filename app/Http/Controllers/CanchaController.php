<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use App\Models\TipoDeCancha;
use Illuminate\Http\Request;

class CanchaController extends Controller
{
    public function index()
    {
        $canchas = Cancha::with('tipo')->get();
    return view('layouts.canchas.index', compact('canchas'));
    }

    public function create()
    {
        $tipos = TipoDeCancha::all();
    return view('layouts.canchas.create', ['cancha' => new Cancha, 'tipos' => $tipos]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo_id' => 'required|exists:tipos_de_cancha,id',
            'ubicacion' => 'required|string|max:255',
            'estado' => 'required|in:activa,inactiva',
        ]);

        Cancha::create($request->all());
        return redirect()->route('canchas.index')->with('success', 'Cancha creada correctamente.');
    }

    public function edit(Cancha $cancha)
    {
        $tipos = TipoDeCancha::all();
    return view('layouts.canchas.edit', compact('cancha', 'tipos'));
    }

    public function update(Request $request, Cancha $cancha)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo_id' => 'required|exists:tipos_de_cancha,id',
            'ubicacion' => 'required|string|max:255',
            'estado' => 'required|in:activa,inactiva',
        ]);

        $cancha->update($request->all());
        return redirect()->route('canchas.index')->with('success', 'Cancha actualizada correctamente.');
    }

    public function destroy(Cancha $cancha)
    {
        $cancha->delete();
        return redirect()->route('canchas.index')->with('success', 'Cancha eliminada correctamente.');
    }

    public function toggleEstado(Cancha $cancha)
    {
        $cancha->estado = $cancha->estado === 'activa' ? 'inactiva' : 'activa';
        $cancha->save();

        return redirect()->route('canchas.index')->with('success', 'Estado de la cancha actualizado.');
    }
}

